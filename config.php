<?php
// بيانات Paymob
define("PAYMOB_API_KEY", "YOUR_API_KEY");
define("PAYMOB_INTEGRATION_ID", "YOUR_INTEGRATION_ID");
define("PAYMOB_IFRAME_ID", "YOUR_IFRAME_ID");

// اتصال بقاعدة البيانات
$conn = mysqli_connect("sql111.infinityfree.com", "if0_41913806", "SYz4zv7yA0C", "if0_41913806_aceenglish");
if (!$conn) {
    die("DB Connection failed: " . mysqli_connect_error());
}
?>
