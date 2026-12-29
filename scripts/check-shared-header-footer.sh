#!/usr/bin/env bash
set -e
cd "$(dirname "$0")/.."
F=resources/views/components/layouts/front.blade.php
grep -q "<x-section slug=\"header\"/>" "$F"
grep -q "<x-section slug=\"footer\"/>" "$F"
! grep -q "<header" "$F"
! grep -q "<footer" "$F"
test "$(grep -c "resources/css/app.css" "$F")" = "1"
test -f resources/views/components/sections/header/v1.blade.php
test -f resources/views/components/sections/footer/v1.blade.php
if grep -rn "app(.Modules.Blog" resources/views | grep -v class_exists | grep -q .; then echo FAIL Blog senza guard; exit 1; fi
echo OK shared header/footer + Blog guard
