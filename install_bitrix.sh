#!/bin/bash
set -e

mkdir -p www/bitrix

curl -L -o bitrix_setup.tar.gz https://www.1c-bitrix.ru/download/files/scripts/bitrixsetup.php

tar -xzf bitrix_setup.tar.gz -C www/bitrix --strip-components=1

rm -f bitrix_setup.tar.gz

echo "Установщик Bitrix готов. Перейдите по адресу http://localhost:8083/bitrix/admin/"
