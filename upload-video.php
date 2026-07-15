<?php
session_start();
include('includes/db.php');

// التحقق من أن المستخدم مسجل دخول
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    die("Unauthorized");
}

// التحقق من أن الملف موجود
if (!isset($_FILES['video']) || $_FILES['video']['error'] === UPLOAD_ERR_NO_FILE) {
    http_response_code(400);
    die("No file uploaded");
}

// معاملات التحقق
$MAX_SIZE = 500 * 1024 * 1024; // 500MB
$ALLOWED_TYPES = ['video/mp4', 'video/webm', 'video/ogg', 'video/quicktime'];
$UPLOAD_DIR = __DIR__ . '/uploads/videos/';

$file = $_FILES['video'];

// التحقق من الحجم
if ($file['size'] > $MAX_SIZE) {
    http_response_code(413);
    die("File too large. Maximum 500MB allowed.");
}

// التحقق من نوع الملف (MIME type)
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mime, $ALLOWED_TYPES)) {
    http_response_code(415);
    die("Invalid file type. Only video files allowed. (Got: $mime)");
}

// التحقق من امتداد الملف
$allowed_extensions = ['mp4', 'webm', 'ogg', 'mov', 'avi'];
$file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($file_ext, $allowed_extensions)) {
    http_response_code(415);
    die("Invalid file extension.");
}

// إنشاء مجلد الرفع إذا لم يكن موجوداً
if (!is_dir($UPLOAD_DIR)) {
    mkdir($UPLOAD_DIR, 0755, true);
}

// إنشاء اسم ملف عشوائي آمن (بدون كشف الاسم الأصلي)
$random_name = bin2hex(random_bytes(16)) . '.' . $file_ext;
$upload_path = $UPLOAD_DIR . $random_name;

// رفع الملف
if (move_uploaded_file($file['tmp_name'], $upload_path)) {
    // إرجاع معرّف الملف العشوائي فقط (لا تعود بالمسار الكامل)
    echo json_encode([
        'success' => true,
        'file_id' => $random_name,
        'message' => 'File uploaded successfully'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to upload file'
    ]);
}

?>
