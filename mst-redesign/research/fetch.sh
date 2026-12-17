#!/bin/bash
# usage: fetch.sh <path-after-wp-json> <outname>  (single read-only GET, then 2s pause)
UA="Mozilla/5.0 (compatible; design-proposal-research; read-only)"
code=$(curl -s -A "$UA" -D "$2.hdr" -o "$2.json" -w '%{http_code}' --max-time 40 "https://mariestopes.org.et/wp-json$1")
echo "$1 -> $code $(wc -c <"$2.json")B $(grep -i '^x-wp-total' "$2.hdr"|tr -d '\r'|tr '\n' ' ')"; sleep 2
