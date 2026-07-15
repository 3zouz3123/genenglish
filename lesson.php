<?php
session_start();
include('includes/db.php');
require_once 'includes/auth.php';

requireLogin();

if (!isset($_GET['id'])) {
    http_response_code(400);
    die("Lesson not found");
}

$lesson_id = intval($_GET['id']);
$user_id = intval($_SESSION['user_id']);

/* ===== نجيب بيانات الدرس ===== */
$stmt = $conn->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt->bind_param("i", $lesson_id);
$stmt->execute();
$lesson = $stmt->get_result()->fetch_assoc();
if (!$lesson) {
    http_response_code(404);
    die("Lesson not found");
}

/* ===== هل الطالب شاري ===== */
$check = mysqli_query($conn,"
    SELECT * FROM lesson_purchases 
    WHERE user_id=$user_id AND lesson_id=$lesson_id
");

$isBought = mysqli_num_rows($check) > 0;

/* ===== شراء الدرس ===== */
if(isset($_POST['buy_lesson'])){

    $user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT coins FROM users WHERE id=$user_id"));

    if($user['coins'] >= $lesson['price']){

        mysqli_query($conn,"
            UPDATE users 
            SET coins = coins - {$lesson['price']} 
            WHERE id = $user_id
        ");

        mysqli_query($conn,"
            INSERT INTO lesson_purchases (user_id, lesson_id)
            VALUES ($user_id, $lesson_id)
        ");

        mysqli_query($conn,"
            INSERT INTO coin_transactions (user_id, amount, type, note)
            VALUES ($user_id, {$lesson['price']}, 'deduct', 'lesson purchase')
        ");

        echo "<p class='text-green-500 text-center'>Purchase completed successfully</p>";
        header("Refresh:1");

    } else {
        echo "<p class='text-red-500 text-center'>Insufficient balance</p>";
    }
}

/* ===== ملفات الدرس ===== */
$files_result = mysqli_query($conn,"SELECT * FROM lesson_files WHERE lesson_id=$lesson_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?php echo htmlspecialchars($lesson['title']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-black text-white p-6 font-sans">

<?php include('navbar.php'); ?>

<h1 class="text-3xl font-bold mb-10 text-center">
    <?php echo htmlspecialchars($lesson['title']); ?>
</h1>

<div class="max-w-4xl mx-auto space-y-8">

<!-- ===== لو مش شاري ===== -->
<?php if(!$isBought): ?>

<div class="bg-gray-900 p-6 rounded text-center">
    <h2 class="text-xl mb-4">Lesson Price: <?= $lesson['price'] ?> Coins</h2>

    <form method="POST">
        <button name="buy_lesson" class="bg-blue-600 px-4 py-2 rounded hover:bg-blue-700">
            Buy Lesson
        </button>
    </form>
</div>

<?php endif; ?>


<!-- Show content only if purchased -->
<?php if($isBought): ?>

<h2 class="text-2xl mb-4 text-center">Lesson Content</h2>

<?php while ($f = mysqli_fetch_assoc($files_result)): ?>
<div class="bg-gray-900 p-6 rounded-lg shadow-lg mb-4">

    <?php if ($f['type'] == 'video'): ?>
        <button 
            class="w-full text-right font-bold text-xl py-3 px-4 bg-blue-100 text-blue-900 rounded hover:bg-blue-200 toggle-video"
            data-target="video-<?php echo $f['id']; ?>">
            <?php echo htmlspecialchars($f['title']); ?>
        </button>

        <div id="video-<?php echo $f['id']; ?>" class="hidden mt-4">
            <div style="padding-bottom: 56.25%; position:relative;">
                <iframe class="absolute top-0 left-0 w-full h-full"
                    src="stream-video.php?file_id=<?php echo $f['id']; ?>"
                    frameborder="0" allowfullscreen allow="autoplay; encrypted-media"></iframe>
            </div>
        </div>

    <?php elseif ($f['type'] == 'pdf'): ?>

        <h2 class="text-xl font-bold mb-4">
            <?php echo htmlspecialchars($f['title']); ?>
        </h2>

        <a href="uploads/pdfs/<?php echo htmlspecialchars($f['url']); ?>"
           class="inline-block bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded"
           target="_blank">
           Download PDF
        </a>

    <?php endif; ?>

</div>
<?php endwhile; ?>

<?php endif; ?>

</div>

<footer class="bg-black text-white py-8 mt-10">
  <div class="max-w-4xl mx-auto text-center px-4">
    <p>This platform was created to prepare students for all aspects of the General Secondary Education stage and beyond.</p>
    <p class="mt-2">Developed by <a href="https://www.instagram.com/3zouz_3/" class="text-blue-300 hover:text-blue-400">KAREEM AZOUZ</a></p>
    <p class="text-gray-400 mt-4">&copy; 2025 AceEnglish. All rights reserved.</p>
  </div>
</footer>

<script>
document.querySelectorAll('.toggle-video').forEach(btn => {
  btn.addEventListener('click', function() {
    const target = document.getElementById(this.dataset.target);
    if (target) {
      target.classList.toggle('hidden');
    }
  });
});
</script>

</body>
</html>