<?php
session_start();
include('includes/db.php');

$books = mysqli_query($conn, "SELECT * FROM books");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Books - AceEnglish</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-black text-white font-sans px-8">

<?php include('navbar.php'); ?>

<section class="py-16">
  <div class="container mx-auto text-center">
    <h2 class="text-3xl font-bold mb-8">Available Books</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php while ($b = mysqli_fetch_assoc($books)): ?>
      <div class="bg-gray-900 rounded-lg overflow-hidden">
        <img src="assets/img/<?php echo htmlspecialchars($b['image']); ?>" class="w-full h-64 object-cover"/>
        <div class="p-4 text-left">
          <h3 class="text-lg font-bold"><?php echo htmlspecialchars($b['title']); ?></h3>
          <p class="text-gray-400 mt-2"><?php echo htmlspecialchars($b['description']); ?></p>
          <p class="mt-2 text-blue-400 font-bold"><?php echo $b['price']; ?> EGP</p>
          <div class="flex justify-between mt-4">
            <a href="buy.php?id=<?php echo $b['id']; ?>" class="bg-blue-600 px-4 py-2 rounded-md hover:bg-blue-700 btn-effect">Buy Now</a>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
  <footer class="bg-black text-white py-8">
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
