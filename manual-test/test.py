#!/usr/bin/python3

import os
import platform
import sys

CGI_VARIABLES = (
    "GATEWAY_INTERFACE",
    "SERVER_SOFTWARE",
    "SERVER_NAME",
    "SERVER_PORT",
    "SERVER_PROTOCOL",
    "REQUEST_METHOD",
    "SCRIPT_NAME",
    "SCRIPT_FILENAME",
    "PATH_INFO",
    "DOCUMENT_ROOT",
    "REMOTE_ADDR",
    "CONTENT_TYPE",
    "CONTENT_LENGTH",
)

print("Content-Type: text/plain; charset=utf-8")
print()
print("Python CGI diagnostics")
print("=======================")
print()
print("Runtime")
print(f"Python version: {sys.version.splitlines()[0]}")
print(f"Implementation: {platform.python_implementation()}")
print(f"Executable: {sys.executable}")
print(f"Platform: {platform.platform()}")
print()
print("CGI/server variables")
for name in CGI_VARIABLES:
    value = os.environ.get(name)
    if value is not None:
        print(f"{name}: {value}")
print()
print("Paths")
print(f"Script: {os.path.realpath(__file__)}")
print(f"Working directory: {os.getcwd()}")
print("Python import path:")
for path in sys.path:
    print(f"  {path or '.'}")