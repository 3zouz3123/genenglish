<?php
session_start();
include('includes/db.php');

if (!isset($_GET['id'])) die("Grade not found");
$grade_id = intval($_GET['id']);

$grade_result = mysqli_query($conn, "SELECT name FROM grades WHERE id=$grade_id");
$grade = mysqli_fetch_assoc($grade_result);
if (!$grade) die("Grade not found");

// Courses for this grade
$courses_result = mysqli_query($conn, "SELECT * FROM courses WHERE grade_id=$grade_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo $grade['name']; ?> - AceEnglish</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>

</head>
<body class="bg-black text-white font-sans px-8">

  <!-- Navbar -->
  <?php include('navbar.php'); ?>

  <!-- Hero Section -->
  <section class="bg-black text-white py-16 text-center">
    <h1 class="text-5xl font-bold mb-4"><?php echo $grade['name']; ?></h1>
  </section>

  <!-- Courses Section -->
  <section class="py-16">
    <div class="container mx-auto text-center">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php while ($course = mysqli_fetch_assoc($courses_result)): ?>
          <div class="bg-gray-900 rounded-lg overflow-hidden cursor-pointer hover:shadow-xl transition" onclick="window.location='course.php?id=<?php echo $course['id']; ?>'">
            <img src="assets/img/<?php echo htmlspecialchars($course['image']); ?>" class="w-full h-64 object-cover"/>
            <div class="p-4 text-center">
              <h3 class="text-lg font-bold"><?php echo htmlspecialchars($course['title']); ?></h3>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-black text-white py-8 mt-10">
    <div class="max-w-4xl mx-auto text-center px-4">
      <p>This platform was created to prepare students for all aspects of the General Secondary Education stage and beyond.</p>
      <p class="mt-2">Developed by <a href="https://www.instagram.com/3zouz_3/" class="text-blue-300 hover:text-blue-400">KAREEM AZOUZ</a></p>
      <p class="text-gray-400 mt-4">&copy; 2025 AceEnglish. All rights reserved.</p>
    </div>
  </footer>

  <!-- تأثير الأزرار -->
  <script>
  const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
  let intervalId = null;
  let mouseX = 50, mouseY = 50;

  function startLetters(btn) {
    intervalId = setInterval(() => {
      const span = document.createElement('span');
      span.className = 'letter-effect';
      span.textContent = letters[Math.floor(Math.random() * letters.length)];
      span.style.left = (mouseX + Math.random()*20 - 10) + '%';
      span.style.top = (mouseY + Math.random()*20 - 10) + '%';
      span.style.fontSize = (1 + Math.random()*1.5) + 'rem';
      btn.appendChild(span);
      setTimeout(() => span.remove(), 900);
    }, 150);
  }

  function stopLetters() {
    clearInterval(intervalId);
    intervalId = null;
  }

  document.querySelectorAll('.btn-effect').forEach(btn => {
    btn.addEventListener('mousemove', function(e) {
      const rect = btn.getBoundingClientRect();
      mouseX = ((e.clientX - rect.left) / rect.width) * 100;
      mouseY = ((e.clientY - rect.top) / rect.height) * 100;
    });
    btn.addEventListener('mouseenter', () => startLetters(btn));
    btn.addEventListener('mouseleave', stopLetters);
    btn.addEventListener('mousedown', () => startLetters(btn));
    btn.addEventListener('mouseup', stopLetters);
  });
  </script>
  <style>
    .letter-effect {
      position: absolute;
      pointer-events: none;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
      z-index: 50;
      font-size: 1.5rem;
      font-weight: bold;
      color: #007AFF;
      opacity: 0.8;
      animation: fly 1s linear forwards;
    }
    @keyframes fly {
      0% { opacity: 1; transform: translate(-50%, -50%) scale(1);}
      50% { opacity: 0; transform: translate(-50%, -150%) scale(2);}
    }
    .btn-effect {
      position: relative;
      overflow: visible;
    }
  </style>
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
