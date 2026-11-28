#!/bin/bash
# بيتنفذ على السيرفر من GitHub Actions (عن طريق SSH): بينسخ الموقع من ~/.qatarat-deploy لـ public_html.
#
# - قاعدة البيانات (storage/database.sqlite) والصور المرفوعة (public/uploads) مش في الريبو،
#   والسكريبت ده مبيمسحش أي حاجة، فهمّا مبيتلمسوش.
# - ملف public_html/.htaccess مبيتكتبش فوقه: قواعد الموقع بتتحط جوه بلوك معلَّم،
#   وأي حاجة تانية cPanel كاتبها (زي إصدار PHP من MultiPHP Manager) بتفضل زي ما هي.
set -euo pipefail
# ملفات PHP لازم متبقاش قابلة للكتابة للجروب، وإلا بعض استضافات cPanel بترجّع 500
umask 022

SRC="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DEPLOYPATH="${DEPLOYPATH:-${HOME:-/home/$(id -un)}/public_html}"

if [ ! -d "$DEPLOYPATH" ]; then
    echo "Deploy folder not found: $DEPLOYPATH" >&2
    exit 1
fi
echo "Deploying $SRC -> $DEPLOYPATH"

mkdir -p "$DEPLOYPATH/storage" "$DEPLOYPATH/public/uploads"
cp -R "$SRC/app" "$SRC/views" "$SRC/public" "$DEPLOYPATH/"
cp "$SRC/storage/.htaccess" "$SRC/storage/.gitkeep" "$DEPLOYPATH/storage/"

# .htaccess: الأول اللي موجود (من غير بلوك الموقع القديم)، وبعده بلوك الموقع.
# بلوك الموقع لازم يبقى في الآخر عشان آخر قاعدة فيه بتحوّل كل الطلبات لـ public/.
BEGIN_MARK="# BEGIN Qatarat-Alnada (managed by deploy/cpanel-deploy.sh - do not edit inside)"
END_MARK="# END Qatarat-Alnada"
target="$DEPLOYPATH/.htaccess"
tmp="$(mktemp "$DEPLOYPATH/.htaccess.tmp.XXXXXX")"
trap 'rm -f "$tmp"' EXIT
{
    if [ -f "$target" ]; then
        awk -v b="$BEGIN_MARK" -v e="$END_MARK" '
            { line = $0; sub(/\r$/, "", line) }
            line == b { skip = 1; next }
            line == e { skip = 0; next }
            !skip
        ' "$target"
    fi
    echo "$BEGIN_MARK"
    awk 1 "$SRC/.htaccess"
    echo "$END_MARK"
} > "$tmp"
chmod 644 "$tmp"
mv -f "$tmp" "$target"
trap - EXIT

echo "Deploy finished."
