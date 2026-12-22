#!/bin/sh
set -eu
cd "$(dirname "$0")"
for file in plandalf.module plandalf.admin.inc plandalf.install tests/check.php; do php -l "$file"; done
PATH="$PWD/.sandbox/bin:$PATH"
if [ -d .sandbox/phpcs/Backdrop ]; then
  "${PHPCS:-phpcs}" --standard=.sandbox/phpcs/Backdrop --extensions=module,inc,install plandalf.module plandalf.install plandalf.admin.inc
fi
php tests/check.php
