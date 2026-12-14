#!/bin/bash

# DuckDNS Dynamic DNS Update Script

DOMAIN="aqassem-tooling"
DUCKDNS_URL="https://www.duckdns.org/update"

if [[ -z "${DUCKDNS_TOKEN}" ]]; then
    echo "Error: DUCKDNS_TOKEN environment variable is not set."
    exit 1
fi

RESPONSE=$(curl -fsS "${DUCKDNS_URL}?domains=${DOMAIN}&token=${DUCKDNS_TOKEN}&ip=")

if [[ "${RESPONSE}" == "OK" ]]; then
    echo "DuckDNS IP update successful."
else
    echo "DuckDNS IP update failed."
    exit 1
fi
