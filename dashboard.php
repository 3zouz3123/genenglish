<?php
session_start();
include('includes/db.php');
require_once 'includes/auth.php';

requireLogin();

// دالة تحويل روابط اليوتيوب المختلفة إلى رابط embed
function getYouTubeEmbedUrl($url) {
    $video_id = '';
    
    // Pattern 1: https://www.youtube.com/watch?v=VIDEO_ID
    if (preg_match('/(?:https?:\/\/)?(?:www\.)?youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/', $url, $match)) {
        $video_id = $match[1];
    }
    // Pattern 2: https://youtu.be/VIDEO_ID
    elseif (preg_match('/(?:https?:\/\/)?youtu\.be\/([a-zA-Z0-9_-]{11})/', $url, $match)) {
        $video_id = $match[1];
    }
    // Pattern 3: Only VIDEO_ID
    elseif (preg_match('/^([a-zA-Z0-9_-]{11})$/', trim($url), $match)) {
        $video_id = $match[1];
    }
    
    if ($video_id) {
        // استخدام youtube-nocookie.com للأمان الأفضل
        return 'https://www.youtube-nocookie.com/embed/' . $video_id . '?rel=0&modestbranding=1';
    }
    
    // Return original URL if not recognized
    return $url;
}

function uploadFile($fileField, $targetDir) {
    if (!empty($_FILES[$fileField]['name'])) {
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $safeName = preg_replace("/[^A-Za-z0-9\.\-_]/", "", $_FILES[$fileField]['name']);
        $fileName = time() . "_" . $safeName;
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES[$fileField]['tmp_name'], $targetFile)) {
            return $fileName;
        }
    }
    return "";
}

// Delete lesson
if(isset($_POST['delete_lesson'])){
    $lesson_id = intval($_POST['lesson_id']);

    mysqli_query($conn,"DELETE FROM lesson_files WHERE lesson_id=$lesson_id");
    mysqli_query($conn,"DELETE FROM lesson_purchases WHERE lesson_id=$lesson_id");
    mysqli_query($conn,"DELETE FROM lessons WHERE id=$lesson_id");

    echo "<p style='color:red;text-align:center;'>Lesson deleted</p>";
}

if (isset($_POST['delete_lesson_file'])) {
    $file_id = intval($_POST['file_id']);

    $file_stmt = $conn->prepare("SELECT type, url FROM lesson_files WHERE id = ?");
    $file_stmt->bind_param("i", $file_id);
    $file_stmt->execute();
    $resource = $file_stmt->get_result()->fetch_assoc();

    if ($resource) {
        if ($resource['type'] === 'uploaded_video' && !empty($resource['url'])) {
            $video_path = __DIR__ . '/uploads/videos/' . $resource['url'];
            if (file_exists($video_path)) {
                unlink($video_path);
            }
        } elseif ($resource['type'] === 'pdf' && !empty($resource['url'])) {
            $pdf_path = __DIR__ . '/uploads/pdfs/' . $resource['url'];
            if (file_exists($pdf_path)) {
                unlink($pdf_path);
            }
        }

        $delete_stmt = $conn->prepare("DELETE FROM lesson_files WHERE id = ?");
        $delete_stmt->bind_param("i", $file_id);
        $delete_stmt->execute();

        echo "<p style='color:red;text-align:center;'>Lesson resource deleted</p>";
    }
}

// Delete course
if(isset($_POST['delete_course'])){
    $course_id = intval($_POST['course_id']);

    $lessons = mysqli_query($conn,"SELECT id FROM lessons WHERE course_id=$course_id");
    while($l = mysqli_fetch_assoc($lessons)){
        mysqli_query($conn,"DELETE FROM lesson_files WHERE lesson_id=".$l['id']);
        mysqli_query($conn,"DELETE FROM lesson_purchases WHERE lesson_id=".$l['id']);
    }

    mysqli_query($conn,"DELETE FROM lessons WHERE course_id=$course_id");
    mysqli_query($conn,"DELETE FROM courses WHERE id=$course_id");

    echo "<p style='color:red;text-align:center;'>Course deleted</p>";
}

// Approve coin request
if(isset($_POST['approve_request'])){
    $request_id = intval($_POST['request_id']);
    $request = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM coin_requests WHERE id=$request_id"));
    if($request && $request['status'] == 'pending'){
        mysqli_query($conn,"UPDATE users SET coins = coins + {$request['amount']} WHERE id = {$request['user_id']}");
        mysqli_query($conn,"INSERT INTO coin_transactions (user_id, amount, type, note) VALUES ({$request['user_id']}, {$request['amount']}, 'purchase', 'approved request')");
        mysqli_query($conn,"UPDATE coin_requests SET status='approved' WHERE id=$request_id");
        echo "<p style='color:green;text-align:center;'>Request approved</p>";
    }
}

// Reject coin request
if(isset($_POST['reject_request'])){
    $request_id = intval($_POST['request_id']);
    mysqli_query($conn,"UPDATE coin_requests SET status='rejected' WHERE id=$request_id");
    echo "<p style='color:red;text-align:center;'>Request rejected</p>";
}

if (isset($_POST['add_course'])) {
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $grade_id = intval($_POST['grade_id']);
    $imageName = uploadFile('image', __DIR__ . "/assets/img/");

    $sql = "INSERT INTO courses (title,description,image,grade_id)
            VALUES ('$title','$description','$imageName','$grade_id')";
    echo mysqli_query($conn,$sql)
        ? "<p class='text-green-600 p-2'>Course created successfully</p>"
        : "<p class='text-red-600 p-2'>Error: ".mysqli_error($conn)."</p>";
}

if(isset($_POST['add_coins'])){
    $user_id = intval($_POST['user_id']);
    $amount = intval($_POST['amount']);

    if($amount > 0){
        mysqli_query($conn,"UPDATE users SET coins = coins + $amount WHERE id = $user_id");

        mysqli_query($conn,"
            INSERT INTO coin_transactions (user_id, amount, type, note)
            VALUES ($user_id, $amount, 'add', 'manual by teacher')
        ");

        echo "<p class='text-green-600 text-center'>Coins added successfully</p>";
    } else {
        echo "<p class='text-red-600 text-center'>رقم غير صحيح</p>";
    }
}

// Add lesson
if (isset($_POST['add_lesson'])) {
    $course_id = intval($_POST['course_id']);
    $lesson_title = mysqli_real_escape_string($conn,$_POST['lesson_title']);
    $price = floatval($_POST['price']); // lesson price

    $sql = "INSERT INTO lessons (course_id, title, price) VALUES ('$course_id', '$lesson_title', '$price')";
    if (mysqli_query($conn, $sql)) {
        $lesson_id = mysqli_insert_id($conn);

        // الفيديوهات من YouTube
        if (!empty($_POST['videos'])) {
            foreach ($_POST['videos'] as $i => $video) {
                $video = trim($video);
                $title = trim($_POST['video_titles'][$i]);
                if ($video != '') {
                    // تحويل رابط اليوتيوب إلى رابط embed
                    $video = getYouTubeEmbedUrl($video);

                    $video = mysqli_real_escape_string($conn,$video);
                    $title = mysqli_real_escape_string($conn,$title);
                    mysqli_query($conn,
                      "INSERT INTO lesson_files (lesson_id,title,type,url)
                       VALUES ('$lesson_id','$title','video','$video')");
                }
            }
        }

        // الفيديوهات المرفوعة (محمية)
        if (!empty($_POST['uploaded_videos'])) {
            foreach ($_POST['uploaded_videos'] as $i => $file_id) {
                $file_id = trim($file_id);
                $title = trim($_POST['uploaded_video_titles'][$i] ?? '');
                if ($file_id != '' && $title != '') {
                    $file_id = mysqli_real_escape_string($conn, $file_id);
                    $title = mysqli_real_escape_string($conn, $title);
                    mysqli_query($conn,
                      "INSERT INTO lesson_files (lesson_id,title,type,url)
                       VALUES ('$lesson_id','$title','uploaded_video','$file_id')");
                }
            }
        }

        // PDF
        if (!empty($_FILES['pdfs']['name'][0])) {
            $uploadDir = "uploads/pdfs/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            foreach ($_FILES['pdfs']['name'] as $i => $name) {
                if ($name != '') {
                    $fileName = time() . "_" . basename($name);
                    move_uploaded_file($_FILES['pdfs']['tmp_name'][$i], $uploadDir.$fileName);

                    $pdf_title = mysqli_real_escape_string($conn,$_POST['pdf_titles'][$i]);
                    mysqli_query($conn,
                      "INSERT INTO lesson_files (lesson_id,title,type,url)
                       VALUES ('$lesson_id','$pdf_title','pdf','$fileName')");
                }
            }
        }

        echo "<p class='text-green-600 p-2'>Lesson and resources added successfully</p>";
    } else {
        echo "<p class='text-red-600 p-2'>خطأ: " . mysqli_error($conn) . "</p>";
    }
}

// Add book
if (isset($_POST['add_book'])) {
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $price = floatval($_POST['price']);
    $imageName = uploadFile('image', __DIR__ . "/assets/img/");

    $sql = "INSERT INTO books (title, description, price, image)
            VALUES ('$title','$description','$price','$imageName')";
    echo mysqli_query($conn,$sql)
        ? "<p class='text-green-600 p-2'>Book added successfully</p>"
        : "<p class='text-red-600 p-2'>Error: ".mysqli_error($conn)."</p>";
}

// Fetch courses
$courses = mysqli_query($conn,
    "SELECT courses.id, courses.title, grades.name AS grade
     FROM courses JOIN grades ON courses.grade_id=grades.id ORDER BY grades.id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Teacher Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<style>
/* الوضع الداكن الافتراضي */
body {
  background-color: #000;
  color: white;
  transition: background-color 0.5s, color 0.5s;
}

/* الوضع الفاتح */
body.light-mode {
  background-color: #fff;
  color: #000;
}

/* البطاقات والكروسات تتأثر */
body.light-mode .bg-gray-900 {
  background-color: #ddd !important;
  color: #000;
}

/* خلي bg-black زي الأبيض */
body.light-mode .bg-black {
  background-color: #fff !important;
  color: #000 !important;
}
</style>
<script>
function showTab(tabId) {
  document.querySelectorAll('.tab-content').forEach(div => div.style.display='none');
  document.getElementById(tabId).style.display = 'block';
}
</script>
</head>
<body class="bg-black text-white p-6 font-sans">
<?php include('navbar.php'); ?>
<div class="max-w-6xl mx-auto">
<h1 class="text-3xl font-bold mb-6">Teacher Dashboard</h1>

<div class="mb-4 space-x-4">
  <button onclick="showTab('add_course')" class="bg-blue-600 hover:bg-blue-800 px-4 py-2 rounded">Add Course</button>
  <button onclick="showTab('add_lesson')" class="bg-green-600 hover:bg-green-800 px-4 py-2 rounded">Add Lesson</button>
  <button onclick="showTab('add_book')" class="bg-blue-600 hover:bg-blue-800 px-4 py-2 rounded">Add Book</button>
  <button onclick="showTab('list_lessons')" class="bg-gray-600 hover:bg-gray-800 px-4 py-2 rounded">Lesson List</button>
  <button onclick="showTab('students')" class="bg-blue-600 hover:bg-blue-800 px-4 py-2 rounded">Students</button>
  <button onclick="showTab('book_orders')" class="bg-yellow-600 hover:bg-yellow-800 px-4 py-2 rounded">Book Orders</button>
  <button onclick="showTab('coin_requests')" class="bg-red-600 hover:bg-red-800 px-4 py-2 rounded">Coin Requests</button>
</div>


<!-- ================= الطلاب ================= -->
<div id="students" class="tab-content" style="display:none">
  <div class="bg-gray-900 p-6 rounded shadow max-w-5xl">
    <h2 class="text-xl font-bold mb-4">Manage Students</h2>

    <table class="min-w-full border text-sm">
      <tr class="bg-gray-700">
        <th class="border p-2">Name</th>
        <th class="border p-2">Email</th>
        <th class="border p-2">Phone</th>
        <th class="border p-2">Coins</th>
        <th class="border p-2">Add Coins</th>
      </tr>

      <?php
      $users = mysqli_query($conn,"SELECT * FROM users");
      while($u = mysqli_fetch_assoc($users)):
      ?>
      <tr>
        <td class="border p-2"><?= htmlspecialchars($u['username']) ?></td>
        <td class="border p-2"><?= htmlspecialchars($u['email']) ?></td>
        <td class="border p-2"><?= htmlspecialchars($u['mobile']) ?></td>
        <td class="border p-2 text-yellow-400 font-bold"><?= $u['coins'] ?></td>

        <td class="border p-2">
          <form method="POST" class="flex space-x-2">
            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
            <input type="number" name="amount" placeholder="Coins" class="text-black p-1 w-20" required>
            <button name="add_coins" class="bg-blue-600 px-2 py-1 rounded hover:bg-blue-800 text-white">
              Add
            </button>
          </form>
        </td>
      </tr>
      <?php endwhile; ?>

    </table>
  </div>
</div>

<div id="add_course" class="tab-content" style="display:block">
<form method="POST" enctype="multipart/form-data" class="bg-gray-900 p-6 rounded shadow max-w-lg space-y-4">
    <input type="hidden" name="add_course" value="1">
    <div><label class="block">Course Name:</label>
        <input type="text" name="title" class="border p-2 w-full text-black" required></div>
    <div><label class="block">Description:</label>
        <textarea name="description" class="border p-2 w-full text-black" required></textarea></div>
    <div><label class="block">Select Grade:</label>
        <select name="grade_id" class="border p-2 w-full text-black" required>
          <option value="1">First Secondary</option>
          <option value="2">Second Secondary - General</option>
          <option value="7">Second Secondary - Baccalaureate</option>
          <option value="3">Third Secondary</option>
          <option value="4">First Preparatory</option>
          <option value="5">Second Preparatory</option>
          <option value="6">Third Preparatory</option>
        </select></div>
    <div><label class="block">Course Image:</label>
        <input type="file" name="image" class="border p-2 w-full text-black"></div>
    <button class="bg-blue-600 hover:bg-blue-800 text-white px-4 py-2 rounded">Save Course</button>
    
</form>
</div>

<div id="add_lesson" class="tab-content" style="display:none">
<form method="POST" enctype="multipart/form-data" class="bg-gray-900 p-6 rounded shadow max-w-2xl space-y-4">
    <input type="hidden" name="add_lesson" value="1">
    <div><label class="block">Select Course:</label>
      <select name="course_id" class="border p-2 w-full text-black" required>
        <?php
        mysqli_data_seek($courses, 0);
        while($c = mysqli_fetch_assoc($courses)): ?>
          <option value="<?= $c['id'] ?>"><?= $c['grade']." - ".$c['title'] ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div><label class="block">Lesson Title:</label>
      <input type="text" name="lesson_title" class="border p-2 w-full text-black" required>
    </div>

    <div><label class="block">Lesson Price (EGP):</label>
      <input type="number" step="0.01" name="price" class="border p-2 w-full text-black" required>
    </div>

    <!-- YouTube Videos Section -->
    <div class="bg-gray-800 p-4 rounded">
      <h3 class="text-lg font-bold mb-3">📺 Option 1: YouTube Videos (up to 3)</h3>
      <?php for($i=0;$i<3;$i++): ?>
      <div class="mb-2">
        <input type="text" name="video_titles[]" placeholder="Video title" class="border p-2 w-full text-black mb-1">
        <input type="text" name="videos[]" placeholder="YouTube URL or Video ID" class="border p-2 w-full text-black">
      </div>
      <?php endfor; ?>
    </div>

    <!-- Protected Uploaded Videos Section -->
    <div class="bg-gray-800 p-4 rounded">
      <h3 class="text-lg font-bold mb-3">🔐 Option 2: Upload Protected Videos (up to 2)</h3>
      <p class="text-sm text-gray-300 mb-3">Upload video files directly (MP4, WebM) - Maximum 500MB per file. These videos are protected and can only be viewed by students who purchase the lesson.</p>
      
      <?php for($i=0;$i<2;$i++): ?>
      <div class="mb-4 p-3 border border-gray-600 rounded">
        <input type="text" name="uploaded_video_titles[]" placeholder="Video title" class="border p-2 w-full text-black mb-2">
        <div class="mb-2">
          <input type="file" id="video_<?php echo $i; ?>" accept="video/*" class="border p-2 w-full text-black video-upload" data-index="<?php echo $i; ?>">
          <small class="text-gray-400">Supported: MP4, WebM, OGG (Max 500MB)</small>
        </div>
        <div id="upload_status_<?php echo $i; ?>" class="text-sm"></div>
        <input type="hidden" name="uploaded_videos[]" id="uploaded_video_id_<?php echo $i; ?>" value="">
      </div>
      <?php endfor; ?>
    </div>

    <!-- PDFs Section -->
    <div class="bg-gray-800 p-4 rounded">
      <h3 class="text-lg font-bold mb-3">📄 PDFs (up to 2)</h3>
      <?php for($i=0;$i<2;$i++): ?>
      <div class="mb-2">
        <input type="text" name="pdf_titles[]" placeholder="PDF title" class="border p-2 w-full text-black mb-1">
        <input type="file" name="pdfs[]" accept=".pdf" class="border p-2 w-full text-black">
      </div>
      <?php endfor; ?>
    </div>

    <button type="submit" class="bg-green-600 hover:bg-green-800 text-white px-4 py-2 rounded w-full font-bold">Save Lesson</button>
</form>

<script>
document.querySelectorAll('.video-upload').forEach(input => {
  input.addEventListener('change', async function() {
    const index = this.getAttribute('data-index');
    const file = this.files[0];
    const statusEl = document.getElementById('upload_status_' + index);
    const hiddenInput = document.getElementById('uploaded_video_id_' + index);
    
    if (!file) return;
    
    // Show uploading status
    statusEl.innerHTML = '<span class="text-yellow-400">⏳ Uploading...</span>';
    
    const formData = new FormData();
    formData.append('video', file);
    
    try {
      const response = await fetch('upload-video.php', {
        method: 'POST',
        body: formData
      });
      
      const data = await response.json();
      
      if (data.success) {
        hiddenInput.value = data.file_id;
        statusEl.innerHTML = '<span class="text-green-400">✓ ' + file.name + ' uploaded successfully</span>';
      } else {
        statusEl.innerHTML = '<span class="text-red-400">✗ Error: ' + data.error + '</span>';
        hiddenInput.value = '';
      }
    } catch (error) {
      statusEl.innerHTML = '<span class="text-red-400">✗ Upload failed: ' + error.message + '</span>';
      hiddenInput.value = '';
    }
  });
});
</script>
</div>

<div id="add_book" class="tab-content" style="display:none">
<form method="POST" enctype="multipart/form-data" class="bg-gray-900 p-6 rounded shadow max-w-lg space-y-4">
    <input type="hidden" name="add_book" value="1">
    <div><label class="block">Book Title:</label>
      <input type="text" name="title" class="border p-2 w-full text-black" required></div>
    <div><label class="block">الوصف:</label>
      <textarea name="description" class="border p-2 w-full text-black" required></textarea></div>
    <div><label class="block">Price:</label>
      <input type="number" name="price" class="border p-2 w-full text-black" required></div>
    <div><label class="block">Book Image:</label>
      <input type="file" name="image" class="border p-2 w-full text-black"></div>
    <button class="bg-blue-600 hover:bg-blue-800 text-white px-4 py-2 rounded">Save Book</button>
</form>
</div>

<div id="list_lessons" class="tab-content" style="display:none">
  <div class="bg-gray-900 p-6 rounded shadow max-w-4xl">
    <h2 class="text-xl font-bold mb-4">All Lessons</h2>
    <table class="min-w-full border">
      <tr class="bg-gray-700">
        <th class="p-2 border">Course</th>
        <th class="p-2 border">Lesson Title</th>
        <th class="p-2 border">Price</th>
        <th class="p-2 border">Resources</th>
      </tr>
      <?php
      $all = mysqli_query($conn,"
        SELECT lessons.*,courses.title as course_title 
        FROM lessons 
        JOIN courses ON lessons.course_id=courses.id
        ORDER BY lessons.id DESC
      ");
      while($l=mysqli_fetch_assoc($all)): ?>
        <tr>
          <td class="border p-2"><?= htmlspecialchars($l['course_title']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($l['title']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($l['price']) ?> EGP</td>
          <td class="border p-2">
            <?php
            $files_result = mysqli_query($conn, "SELECT id, title, type, url FROM lesson_files WHERE lesson_id = " . intval($l['id']) . " ORDER BY id DESC");
            if (mysqli_num_rows($files_result) > 0):
                while ($resource = mysqli_fetch_assoc($files_result)):
            ?>
              <div class="mb-2 rounded bg-gray-800 p-2">
                <div class="text-sm font-semibold"><?= htmlspecialchars($resource['title'] ?: 'Untitled') ?></div>
                <div class="text-xs text-gray-400 mb-2">Type: <?= htmlspecialchars($resource['type']) ?></div>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="file_id" value="<?= intval($resource['id']) ?>">
                  <button type="submit" name="delete_lesson_file" class="bg-red-600 hover:bg-red-700 px-2 py-1 rounded text-xs">Delete</button>
                </form>
              </div>
            <?php
                endwhile;
            else:
                echo '<span class="text-gray-400 text-sm">No resources yet</span>';
            endif;
            ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>

<div id="book_orders" class="tab-content" style="display:none">
  <div class="bg-gray-900 p-6 rounded shadow max-w-5xl">
    <h2 class="text-xl font-bold mb-4">Book Purchase Orders</h2>
    <table class="min-w-full border text-sm">
      <tr class="bg-gray-700">
        <th class="border p-2">Book</th>
        <th class="border p-2">Name</th>
        <th class="border p-2">Phone</th>
        <th class="border p-2">Email</th>
        <th class="border p-2">Governorate</th>
        <th class="border p-2">Address</th>
        <th class="border p-2">Order Date</th>
      </tr>
      <?php
      $orders = mysqli_query($conn,"
        SELECT book_orders.*, books.title AS book_title
        FROM book_orders 
        JOIN books ON book_orders.book_id=books.id
        ORDER BY book_orders.created_at DESC");
      while($o = mysqli_fetch_assoc($orders)): ?>
        <tr>
          <td class="border p-2"><?= htmlspecialchars($o['book_title']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($o['full_name']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($o['phone']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($o['email']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($o['governorate']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($o['address']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($o['created_at']) ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>

<div id="coin_requests" class="tab-content" style="display:none">
  <div class="bg-gray-900 p-6 rounded shadow max-w-5xl">
    <h2 class="text-xl font-bold mb-4">Coin Purchase Requests</h2>
    <table class="min-w-full border text-sm">
      <tr class="bg-gray-700">
        <th class="border p-2">Student</th>
        <th class="border p-2">Amount</th>
        <th class="border p-2">Proof</th>
        <th class="border p-2">Status</th>
        <th class="border p-2">Request Date</th>
        <th class="border p-2">Action</th>
      </tr>
      <?php
      $requests = mysqli_query($conn,"
        SELECT coin_requests.*, users.username
        FROM coin_requests
        JOIN users ON coin_requests.user_id=users.id
        WHERE status='pending'
        ORDER BY coin_requests.created_at DESC");
      while($r = mysqli_fetch_assoc($requests)): ?>
        <tr>
          <td class="border p-2"><?= htmlspecialchars($r['username']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($r['amount']) ?> coins</td>
          <td class="border p-2">
            <?php if($r['image']): ?>
              <a href="uploads/transfers/<?= htmlspecialchars($r['image']) ?>" target="_blank" class="text-blue-400">View Image</a>
            <?php else: ?>
              No image provided
            <?php endif; ?>
          </td>
          <td class="border p-2"><?= htmlspecialchars($r['status']) ?></td>
          <td class="border p-2"><?= htmlspecialchars($r['created_at']) ?></td>
          <td class="border p-2">
            <form method="POST" style="display:inline;">
              <input type="hidden" name="request_id" value="<?= $r['id'] ?>">
              <button type="submit" name="approve_request" class="bg-green-600 hover:bg-green-700 px-2 py-1 rounded text-sm">Approve</button>
            </form>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="request_id" value="<?= $r['id'] ?>">
              <button type="submit" name="reject_request" class="bg-red-600 hover:bg-red-700 px-2 py-1 rounded text-sm">Reject</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
  // Load saved theme
  const savedTheme = localStorage.getItem('theme');
  if (savedTheme === 'light') {
    document.body.classList.add('light-mode');
  }
});
</script>
</body>
</html>
