#!/bin/bash
# بيدمج قواعد الموقع في ملف public_html/.htaccess من غير ما يمسح اللي cPanel كاتبه فيه (زي إصدار PHP).
#
# الاستخدام:  deploy/merge-htaccess.sh SERVER_HTACCESS SITE_HTACCESS > MERGED
#   SERVER_HTACCESS  نسخة الملف اللي على السيرفر (لو مش موجودة، بيتعامل معاها كأنها فاضية)
#   SITE_HTACCESS    ملف .htaccess بتاع الموقع من الريبو
#
# الناتج: كل اللي في ملف السيرفر من غير بلوك الموقع القديم، وبعده بلوك الموقع الجديد.
# بلوك الموقع لازم يبقى في الآخر، لأن آخر قاعدة فيه بتحوّل كل الطلبات لـ public/.
set -euo pipefail

server="${1:?server .htaccess path}"
site="${2:?site .htaccess path}"

if [ -f "$server" ]; then
    awk '
        { line = $0; sub(/\r$/, "", line) }
        index(line, "# BEGIN Qatarat-Alnada") == 1 { skip = 1; next }
        index(line, "# END Qatarat-Alnada") == 1   { skip = 0; next }
        !skip
    ' "$server"
fi
echo "# BEGIN Qatarat-Alnada (managed by the GitHub Actions deploy - do not edit inside)"
awk '{ sub(/\r$/, "") } 1' "$site"
echo "# END Qatarat-Alnada"
