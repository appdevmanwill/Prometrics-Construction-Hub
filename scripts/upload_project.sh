#!/bin/bash
set -euo pipefail

: "${PCH_FTP_HOST:?Set PCH_FTP_HOST before uploading.}"
: "${PCH_FTP_USER:?Set PCH_FTP_USER before uploading.}"
: "${PCH_FTP_PASSWORD:?Set PCH_FTP_PASSWORD before uploading.}"

lftp -u "$PCH_FTP_USER","$PCH_FTP_PASSWORD" "$PCH_FTP_HOST" <<EOF
set ssl:verify-certificate yes;
set net:timeout 30;
set net:max-retries 3;
set net:reconnect-interval-base 5;
mirror -R --parallel=4 \
  --exclude node_modules/ \
  --exclude .git/ \
  --exclude .github/ \
  --exclude tests/ \
  --exclude storage/logs/ \
  --exclude storage/framework/cache/data/ \
  --exclude storage/framework/sessions/ \
  --exclude storage/framework/views/ \
  --exclude .phpunit.result.cache \
  --exclude pch_deployment.zip \
  ./ ./;
quit
EOF
