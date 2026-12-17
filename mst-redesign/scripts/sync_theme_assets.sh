#!/bin/bash
# Copies the approved design-system and concept assets into the child theme (single source of truth stays in design-system/ and concept/).
set -e; cd "$(dirname "$0")/.."; A=wordpress/theme/assets
mkdir -p $A/fonts $A/img
cp design-system/tokens.css $A/; cp -r design-system/fonts/. $A/fonts/; cp concept/concept.css $A/; cp concept/img/*.webp $A/img/
echo "theme assets synced"
