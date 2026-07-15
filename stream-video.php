<?php
session_start();
include('includes/db.php');
require_once 'includes/auth.php';

requireLogin();

$user_id = intval($_SESSION['user_id']);
$file_id = intval($_GET['file_id'] ?? 0);

if (!$file_id) {
    http_response_code(400);
    die("Invalid file ID");
}

// الحصول على معلومات الملف والدرس
$file_query = mysqli_query($conn, "
    SELECT lf.*, lessons.id as lesson_id, lessons.price
    FROM lesson_files lf
    JOIN lessons ON lf.lesson_id = lessons.id
    WHERE lf.id = $file_id AND lf.type = 'video'
");

$file = mysqli_fetch_assoc($file_query);
if (!$file) {
    http_response_code(404);
    error_log("Video access attempt - File not found: $file_id by user: $user_id");
    die("File not found");
}

$lesson_id = $file['lesson_id'];
$is_free = ($file['price'] <= 0);

// التحقق من أن المستخدم اشترى الدرس أو أنه درس مجاني
$purchase_check = mysqli_query($conn, "
    SELECT COUNT(*) as count 
    FROM lesson_purchases 
    WHERE user_id = $user_id AND lesson_id = $lesson_id
");
$purchase = mysqli_fetch_assoc($purchase_check);
$has_purchased = ($purchase['count'] > 0) || $is_free;

if (!$has_purchased) {
    http_response_code(403);
    error_log("Video access denied - Unpaid lesson: $lesson_id by user: $user_id");
    die("Access Denied: You have not purchased this lesson");
}

// تسجيل محاولة الوصول
$timestamp = date('Y-m-d H:i:s');
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
error_log("Video accessed: file=$file_id, lesson=$lesson_id, user=$user_id, ip=$ip, time=$timestamp");

// الحصول على رابط الفيديو
$video_url = $file['url'];
    $file_type = $file['type'];

    // إذا كان الفيديو من YouTube
    if ($file_type === 'video') {
        // إعادة التوجيه إلى صفحة عرض آمنة
        header("Content-Type: text/html; charset=utf-8");
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Video Player</title>
            <style>
                body {
                    background: #000;
                    margin: 0;
                    padding: 20px;
                    font-family: Arial, sans-serif;
                }
                .player-container {
                    max-width: 800px;
                    margin: 0 auto;
                }
                iframe {
                    width: 100%;
                    height: 500px;
                    border: none;
                    border-radius: 8px;
                }
                .warning {
                    background: #ffeb3b;
                    color: #000;
                    padding: 15px;
                    border-radius: 5px;
                    margin-bottom: 20px;
                    font-weight: bold;
                    text-align: center;
                }
                .notice {
                    background: rgba(255,255,255,0.1);
                    color: #fff;
                    padding: 10px;
                    border-radius: 5px;
                    font-size: 12px;
                    margin-top: 10px;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="player-container">
                <div class="warning">
                    ⚠️ This video is protected and restricted to authorized users only.
                    Recording, screenshotting, or sharing is strictly prohibited.
                </div>
                <iframe src="<?php echo htmlspecialchars($video_url); ?>" 
                        allowfullscreen 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        referrerpolicy="no-referrer-when-downgrade"
                        frameborder="0">
                </iframe>
                <div class="notice">
                    📹 Access to this video is logged and monitored for compliance.
                </div>
            </div>
            <script>
                // منع تحميل الملفات الوسائط
                document.oncontextmenu = function(e) { 
                    e.preventDefault();
                    alert("This content is protected. Copying or downloading is not allowed.");
                    return false; 
                };
                
                // منع بعض اختصارات لوحة المفاتيح
                document.onkeydown = function(e) {
                    // Disable F12, Ctrl+Shift+I, Ctrl+Shift+C, Ctrl+Shift+J
                    if (e.key === 'F12' || 
                        (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'C' || e.key === 'J'))) {
                        e.preventDefault();
                        return false;
                    }
                };
            </script>
        </body>
        </html>
        <?php
        exit();
    } 
    // إذا كان فيديو مرفوع محمي
    elseif ($file_type === 'uploaded_video') {
        // معالجة الفيديو المحمي
        $video_file_path = __DIR__ . '/uploads/videos/' . $video_url;
        
        // التحقق من وجود الملف
        if (!file_exists($video_file_path)) {
            http_response_code(404);
            error_log("Video file not found: $video_file_path by user: $user_id");
            die("File not found");
        }
        
        // الحصول على معلومات الملف
        $file_size = filesize($video_file_path);
        $file_mime = mime_content_type($video_file_path);
        
        // معالجة Range requests (للتقدم في الفيديو)
        $start = 0;
        $end = $file_size - 1;
        
        if (isset($_SERVER['HTTP_RANGE'])) {
            if (preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $matches)) {
                $start = intval($matches[1]);
                if ($matches[2] !== '') {
                    $end = intval($matches[2]);
                }
            }
        }
        
        // إرسال الرؤوس
        header('Accept-Ranges: bytes');
        
        if (isset($_SERVER['HTTP_RANGE'])) {
            header('HTTP/1.1 206 Partial Content');
            header("Content-Range: bytes {$start}-{$end}/{$file_size}");
            header("Content-Length: " . ($end - $start + 1));
        } else {
            header("Content-Length: {$file_size}");
        }
        
        header("Content-Type: {$file_mime}");
        header("Content-Disposition: inline");
        header("Cache-Control: public, max-age=86400");
        
        // منع التحميل المباشر بدون صلاحيات
        header("X-Content-Type-Options: nosniff");
        
        // تسجيل الوصول
        $timestamp = date('Y-m-d H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        error_log("Protected video stream: file=$file_id, lesson=$lesson_id, user=$user_id, ip=$ip, time=$timestamp, range=$start-$end");
        
        // فتح وإرسال الملف
        $fp = fopen($video_file_path, 'rb');
        if (!$fp) {
            http_response_code(500);
            die("Failed to open file");
        }
        
        fseek($fp, $start);
        $buffer_size = 1024 * 64; // 64KB chunks
        $bytes_sent = 0;
        $bytes_to_send = $end - $start + 1;
        
        while (!feof($fp) && $bytes_sent < $bytes_to_send) {
            $chunk_size = min($buffer_size, $bytes_to_send - $bytes_sent);
            echo fread($fp, $chunk_size);
            $bytes_sent += $chunk_size;
        }
        
        fclose($fp);
        exit();
    }
