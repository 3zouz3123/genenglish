<?php
session_start();
include('includes/db.php');

if (!isset($_GET['id'])) die("Grade not found");
$grade_id = intval($_GET['id']);

// Load grade data
$res = mysqli_query($conn, "SELECT name FROM grades WHERE id=$grade_id");
$grade = mysqli_fetch_assoc($res);
if (!$grade) die("Grade not found");

// Load courses for this grade
$courses = mysqli_query($conn, "SELECT * FROM courses WHERE grade_id=$grade_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?php echo $grade['name']; ?></title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-black text-white font-sans">
<?php include('navbar.php'); ?>
<h1 class="text-4xl font-bold text-center py-8"><?php echo $grade['name']; ?></h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
<?php while($c = mysqli_fetch_assoc($courses)): ?>
    <div class="bg-gray-900 rounded shadow overflow-hidden">
        <img src="assets/img/<?php echo htmlspecialchars($c['image']); ?>" class="w-full h-48 object-cover">
        <div class="p-4">
            <h2 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($c['title']); ?></h2>
            <p class="text-gray-400"><?php echo htmlspecialchars($c['description']); ?></p>
            <a href="course.php?id=<?php echo $c['id']; ?>"
               class="mt-4 inline-block bg-blue-600 px-4 py-2 rounded hover:bg-blue-700 text-white">
               View Details
            </a>
        </div>
    </div>
<?php endwhile; ?>
</div>
    <footer class="bg-black text-white py-8 mt-10">
    <div class="max-w-4xl mx-auto text-center px-4">
      <p>This platform was created to prepare students for all aspects of the General Secondary Education stage and beyond.</p>
      <p class="mt-2">Developed by <a href="https://www.instagram.com/3zouz_3/" class="text-blue-300 hover:text-blue-400">KAREEM AZOUZ</a></p>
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
  background-color: #000; /* دايماً أسود */
  color: white;
  transition: color 0.5s;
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
