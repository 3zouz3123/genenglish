#!/bin/bash
# استرجاع النسخ الاحتياطية - Restore Backups Script

echo "=== استرجاع النسخ الاحتياطية ==="
echo ""
echo "اختر الملف الذي تريد استرجاعه:"
echo "1. dashboard.php"
echo "2. lesson.php"
echo "3. stream-video.php"
echo "4. جميع الملفات"
echo "5. إلغاء"
echo ""

read -p "اختر (1-5): " choice

case $choice in
    1)
        echo "جاري استرجاع dashboard.php..."
        cp backups/dashboard.php.backup dashboard.php
        echo "✓ تم استرجاع dashboard.php"
        ;;
    2)
        echo "جاري استرجاع lesson.php..."
        cp backups/lesson.php.backup lesson.php
        echo "✓ تم استرجاع lesson.php"
        ;;
    3)
        echo "جاري استرجاع stream-video.php..."
        cp backups/stream-video.php.backup stream-video.php
        echo "✓ تم استرجاع stream-video.php"
        ;;
    4)
        echo "جاري استرجاع جميع الملفات..."
        cp backups/dashboard.php.backup dashboard.php
        cp backups/lesson.php.backup lesson.php
        cp backups/stream-video.php.backup stream-video.php
        echo "✓ تم استرجاع جميع الملفات"
        ;;
    5)
        echo "تم الإلغاء"
        exit 0
        ;;
    *)
        echo "اختيار غير صحيح"
        exit 1
        ;;
esac

echo ""
echo "تحذير: تأكد من حذف مجلد uploads/videos/ أيضاً إذا أردت إرجاع النسخة القديمة تماماً"
