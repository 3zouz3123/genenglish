<?php
session_start();
include('includes/db.php');
require_once 'includes/auth.php';

requireLogin();

if (!isset($_GET['id'])) {
    http_response_code(400);
    die("Book not found");
}

$book_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
if (!$book) {
    http_response_code(404);
    die("Book not found");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gov = trim($_POST['governorate'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $address = trim($_POST['address'] ?? '');

    if ($name === '' || $phone === '' || $gov === '' || $email === false || $address === '') {
        http_response_code(400);
        die("Please fill in all fields correctly.");
    }

    $insert = $conn->prepare("INSERT INTO book_orders (book_id, full_name, phone, governorate, email, address) VALUES (?, ?, ?, ?, ?, ?)");
    $insert->bind_param("isssss", $book_id, $name, $phone, $gov, $email, $address);
    $insert->execute();
    echo "<script>alert('Your order has been placed successfully');window.location='books.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Buy Book</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-black text-white p-8">

<?php include('navbar.php'); ?>
<div class="max-w-2xl mx-auto">

<h1 class="text-3xl font-bold mb-4 text-center">Buy: <?php echo htmlspecialchars($book['title']); ?></h1>

<form method="POST" class="bg-white text-black p-6 rounded shadow max-w-lg mx-auto space-y-4">
  <div>
    <label class="block">Full Name:</label>
    <input type="text" name="full_name" class="border p-2 w-full" required>
  </div>
  <div>
    <label class="block">Phone Number:</label>
    <input type="text" name="phone" class="border p-2 w-full" required>
  </div>
  <div>
    <label class="block">Governorate:</label>
    <input type="text" name="governorate" class="border p-2 w-full" required>
  </div>
  <div>
    <label class="block">Email:</label>
    <input type="email" name="email" class="border p-2 w-full" required>
  </div>
  <div>
    <label class="block">Address:</label>
    <textarea name="address" class="border p-2 w-full" required></textarea>
  </div>
  <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit Order</button>
</form>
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
