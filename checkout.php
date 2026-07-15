<?php
session_start();
require "config.php";
require_once "includes/auth.php";

requireLogin();

if (!isset($_GET['lesson_id'])) {
    http_response_code(400);
    die("Lesson not found.");
}

$lesson_id = intval($_GET['lesson_id']);
$user_id = intval($_SESSION['user_id']);

$stmt = $conn->prepare("INSERT INTO payments (user_id, lesson_id, amount, status) VALUES (?, ?, 0, 'paid')");
$stmt->bind_param("ii", $user_id, $lesson_id);
$stmt->execute();

header("Location: lesson.php?id=$lesson_id");
exit;
?>
