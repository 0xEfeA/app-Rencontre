#!/usr/bin/env bash
set -euo pipefail

COUNT="${1:-10}"
PASSWORD="${2:-Test1234!}"

php bin/console app:create-test-users --count="$COUNT" --password="$PASSWORD"

