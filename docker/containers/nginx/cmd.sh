#!/usr/bin/env sh
set -eu

envsubst '${NGINX_HTTP_PORT} ${NGINX_DOMAIN} ${PROJECT_FOLDER}' < /default.conf.template > /etc/nginx/conf.d/default.conf

nginx -g 'daemon off;'
