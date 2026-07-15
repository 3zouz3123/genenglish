<?php
session_start();
include('includes/db.php');
require_once 'includes/auth.php';

requireLogin();

if (!isset($_GET['id'])) {
    http_response_code(400);
    die("Course not found");
}
$course_id = intval($_GET['id']);
$user_id = intval($_SESSION['user_id']);

$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
if (!$course) {
    http_response_code(404);
    die("Course not found");
}

// هجيب الدروس ومعاها هل الطالب دافع
$query = "
SELECT l.*,
(SELECT COUNT(*) FROM payments p 
 WHERE p.lesson_id=l.id AND p.user_id=$user_id AND p.status='paid') AS is_paid
FROM lessons l WHERE l.course_id=$course_id
";
$lessons = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?php echo htmlspecialchars($course['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-black text-white px-6 font-sans">
<?php include('navbar.php'); ?>

<h1 class="text-4xl font-bold text-center py-8">
    <?php echo htmlspecialchars($course['title']); ?>
</h1>

<div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<?php while($l = mysqli_fetch_assoc($lessons)): ?>
    <div class="bg-gray-900 rounded-lg shadow-lg overflow-hidden flex flex-col">
        <?php if (!empty($l['image'])): ?>
            <img src="assets/img/<?php echo htmlspecialchars($l['image']); ?>" 
                 alt="Lesson Image" class="w-full h-40 object-cover">
        <?php else: ?>
            <div class="w-full h-40 bg-gray-700 flex items-center justify-center text-gray-400">
                No image available
            </div>
        <?php endif; ?>

        <div class="p-4 flex flex-col flex-grow">
            <h2 class="text-xl font-bold mb-2">
                <?php echo htmlspecialchars($l['title']); ?>
            </h2>
            <p class="text-yellow-400 mb-4">
                Price: <?php echo isset($l['price']) ? $l['price'] : 0; ?> EGP
            </p>

            <?php if ($l['is_paid']): ?>
                <a href="lesson.php?id=<?php echo $l['id']; ?>" 
                   class="mt-auto bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-center">
                   View Lesson
                </a>
            <?php else: ?>
                <a href="checkout.php?lesson_id=<?php echo $l['id']; ?>" 
                   class="mt-auto bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-center font-bold">
                   Buy Lesson
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php endwhile; ?>
</div>

<footer class="bg-black text-white py-8 mt-10">
  <div class="max-w-4xl mx-auto text-center px-4">
    <p>This platform was created to prepare students for all aspects of the General Secondary Education stage and beyond.</p>
    <p class="mt-2">Developed by <a href="https://www.instagram.com/3zouz_3/" class="text-blue-400 hover:text-blue-500">KAREEM AZOUZ</a></p>
    <p class="text-gray-400 mt-4">&copy; 2025 AceEnglish. All rights reserved.</p>
  </div>
</footer>

<style>
body {
  background-color: #000;
  color: white;
  transition: background-color 0.5s, color 0.5s;
}
footer {
  background-color: #000;
  color: white;
  transition: color 0.5s;
}
body.light-mode {
  background-color: #fff;
  color: #000;
}
body.light-mode .bg-gray-900 {
  background-color: #ddd !important;
  color: #000;
}
body.light-mode .bg-black {
  background-color: #fff !important;
  color: #000 !important;
}
</style>

<script>
const toggle = document.getElementById('themeToggle');
if (toggle) {
  toggle.addEventListener('change', () => {
    document.body.classList.toggle('light-mode', toggle.checked);
  });
}
</script>

</body>
</html>
