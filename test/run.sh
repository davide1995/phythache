#!/bin/sh
set -eu

image_repository='vanod1/phythache'
phpunit_version='10.5.67'
phpunit_phar=''

usage() {
    printf 'Usage: %s <phythache-tag>\n' "${0##*/}"
    printf '       %s --help\n' "${0##*/}"
}

require_command() {
    if ! command -v "$1" >/dev/null 2>&1; then
        printf 'Required command not found: %s\n' "$1" >&2
        exit 127
    fi
}

cleanup() {
    if [ -n "$phpunit_phar" ]; then
        rm -f "$phpunit_phar"
    fi
}

if [ "$#" -eq 1 ] && { [ "$1" = '-h' ] || [ "$1" = '--help' ]; }; then
    usage
    exit 0
fi

if [ "$#" -ne 1 ] || [ -z "$1" ]; then
    printf 'Expected exactly one non-empty phythache tag.\n' >&2
    usage >&2
    exit 2
fi

tag=$1
image="${image_repository}:$tag"
test_dir=$(CDPATH= cd "$(dirname "$0")" && pwd)
repo_root=$(CDPATH= cd "$test_dir/.." && pwd)

require_command curl
require_command docker
require_command mktemp

trap cleanup 0
phpunit_phar=$(mktemp "${TMPDIR:-/tmp}/phythache-phpunit.XXXXXX")

curl \
    --fail \
    --location \
    --silent \
    --show-error \
    --output "$phpunit_phar" \
    "https://phar.phpunit.de/phpunit-${phpunit_version}.phar"

docker run \
    --quiet \
    --rm \
    --env "PHYTHACHE_TAG=$tag" \
    --volume "$phpunit_phar:/phpunit.phar:ro" \
    --volume "$test_dir:/tests:ro" \
    --volume "$repo_root/manual-test/test.py:/var/www/html/test.py:ro" \
    --entrypoint php \
    "$image" \
    /phpunit.phar \
    --no-coverage \
    --cache-directory=/tmp/phpunit-cache \
    /tests
