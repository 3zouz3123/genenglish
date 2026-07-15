<?php
session_start();
include("includes/db.php");

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("You must log in first.");
}

$user_id = intval($_SESSION['user_id']); // حماية

// Fetch user data
$stmt = $conn->prepare("SELECT username, coins FROM users WHERE id = ?");$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// معالجة طلب شراء العملات
$message = "";

if (isset($_POST['request_coins'])) {
    $coin_amount = intval($_POST['coin_amount']);

    if ($coin_amount > 0) {
        // Upload image
        $imageName = "";
        if (!empty($_FILES['transfer_image']['name'])) {
            $uploadDir = "uploads/transfers/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $safeName = preg_replace("/[^A-Za-z0-9\.\-_]/", "", $_FILES['transfer_image']['name']);
            $imageName = time() . "_" . $safeName;
            move_uploaded_file($_FILES['transfer_image']['tmp_name'], $uploadDir . $imageName);
        }

        // إدراج الطلب
        $stmt = $conn->prepare("INSERT INTO coin_requests (user_id, amount, image, status) VALUES (?, ?, ?, 'pending')");
        $stmt->bind_param("iis", $user_id, $coin_amount, $imageName);

        if ($stmt->execute()) {
            $message = "<p class='text-green-600 text-center p-3 bg-green-900 rounded'>Your request has been sent successfully. It will be reviewed shortly. ✅</p>";
        } else {
            $message = "<p class='text-red-600 text-center p-3 bg-red-900 rounded'>An error occurred while submitting the request.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Buy Coins</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-black text-white min-h-screen font-sans">

<?php include('navbar.php'); ?>

<div class="max-w-2xl mx-auto">
  <h1 class="text-4xl font-bold mb-6 text-center">Buy Coins</h1>
  
  <?php echo $message; ?>
  
  <div class="bg-gradient-to-r from-blue-700 to-blue-500 rounded-lg p-6 mb-6 shadow-lg">
    <p class="text-gray-300 mb-2">Current balance:</p>
    <p class="text-5xl font-bold text-blue-100"><?php echo $user['coins']; ?></p>
    <p class="text-sm text-gray-400 mt-2">coins</p>
  </div>
  
  <div class="bg-gray-900 rounded-lg p-6 mb-6 shadow-lg">
    <h2 class="text-xl font-bold mb-4">Instapay Transfer Information</h2>
    <p class="text-gray-300 mb-2">Phone number: <strong>01005027324</strong></p>
    <p class="text-gray-300 mb-2">Account holder: <strong>Mahmoud Abdelhafez</strong></p>
    <p class="text-gray-300 mb-4">Rate: 1 coin = 1 EGP</p>
    <p class="text-sm text-blue-400">Transfer the amount to the account above, then upload your transfer screenshot below.</p>
  </div>
  
  <!-- Request form -->
  <div class="bg-gray-900 rounded-lg p-6">
    <h2 class="text-xl font-bold mb-4">Submit Purchase Request</h2>
    <form method="POST" enctype="multipart/form-data">
      <label class="block text-sm text-gray-400 mb-2">Requested coin amount:</label>
      <input type="number" name="coin_amount" min="1" required class="w-full mb-4 p-2 bg-gray-800 text-white rounded">
      
      <label class="block text-sm text-gray-400 mb-2">Transfer proof image (screenshot):</label>
      <input type="file" name="transfer_image" accept="image/*" required class="w-full mb-4 p-2 bg-gray-800 text-white rounded">
      
      <button type="submit" name="request_coins" class="w-full bg-blue-600 hover:bg-blue-700 px-4 py-3 rounded font-bold text-white transition-shadow shadow-lg hover:shadow-xl">
        Submit Request
      </button>
    </form>
  </div>

</div>

</body>
</html>