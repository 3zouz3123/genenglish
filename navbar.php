<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('includes/db.php'); 
?>

<nav class="navbar p-4 shadow-md relative">
  <div class="container mx-auto flex justify-between items-center">
    
    <a href="index.php" class="text-4xl font-bold">AceEnglish</a>

    <ul class="hidden md:flex space-x-6 items-center">

      <li>
        <label class="switch">
          <input type="checkbox" id="themeToggle">
          <span class="slider"></span>
        </label>
      </li>

      <?php if (isset($_SESSION['user_id'])): ?>

        <?php
          $uid = $_SESSION['user_id'];
          $q = mysqli_query($conn,"SELECT username, coins FROM users WHERE id = $uid");
          $user = mysqli_fetch_assoc($q);
        ?>

        <!-- User name -->
        <li class="text-xl font-bold">
          Hi, <?= htmlspecialchars($user['username']); ?>
        </li>

        <li>
          <span class="bg-yellow-500 text-black px-3 py-1 rounded-full font-bold">
            💰 <?= $user['coins']; ?> Coins
          </span>
        </li>


                <li>
          <a href="buy_coins.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-bold transition">
            buy coins
          </a>
        </li>

        <!-- Logout -->
        <li>
          <a href="Logout.php" 
             class="text-xl font-semibold hover:text-gray-400 px-4 py-2 border border-gray-500 rounded-lg">
             Logout
          </a>
        </li>

      <?php else: ?>

        <li>
          <a href="Login.php" class="text-xl hover:text-gray-400 px-6 py-2">
            Login
          </a>
        </li>
        

        <li>
          <a href="Signup.php" class="text-xl hover:text-gray-400 px-6 py-2">
            Sign Up
          </a>
        </li>

      <?php endif; ?>

    </ul>
  </div>
</nav>

<style>
:root {
  --primary-blue: #2563EB;
  --primary-hover: #1D4ED8;
  --navy: #0F172A;
  --white: #FFFFFF;
  --light-gray: #F8FAFC;
  --border-gray: #E2E8F0;
  --primary-text: #111827;
  --secondary-text: #64748B;
  --dark-card: #1E293B;
  --dark-surface: #1E293B;
}

.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
  margin-left: 10px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, var(--primary-blue), #1D4ED8);
  border-radius: 24px;
  transition: all 0.4s ease;
  box-shadow: inset 0 2px 4px rgba(0,0,0,0.18), 0 0 10px rgba(37,99,235,0.2);
}

.slider:before {
  position: absolute;
  content: "🌙";
  font-size: 14px;
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background: linear-gradient(135deg, #fff, #F5F5F7);
  border-radius: 50%;
  transition: all 0.4s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 4px rgba(0,0,0,0.12), 0 0 5px rgba(255,255,255,0.36);
}

input:checked + .slider {
  background: linear-gradient(135deg, var(--primary-blue), var(--primary-hover));
  box-shadow: inset 0 2px 4px rgba(0,0,0,0.18), 0 0 15px rgba(37,99,235,0.3);
}

input:checked + .slider:before {
  content: "☀️";
  transform: translateX(26px);
  background: linear-gradient(135deg, #ffd700, #ffa500);
  box-shadow: 0 2px 4px rgba(0,0,0,0.2), 0 0 8px rgba(255,215,0,0.6);
}

.slider:hover {
  transform: scale(1.05);
  box-shadow: inset 0 4px 8px rgba(0,0,0,0.22), 0 0 18px rgba(37,99,235,0.24);
}

.navbar {
  background-color: var(--white) !important;
  border-bottom: 1px solid var(--border-gray) !important;
  box-shadow: 0 1px 0 rgba(17, 24, 39, 0.04) !important;
}

.navbar a {
  color: var(--primary-text) !important;
}

.navbar a:hover {
  color: var(--primary-blue) !important;
}

body:not(.light-mode) .navbar {
  background-color: var(--navy) !important;
  border-bottom: 1px solid rgba(255,255,255,0.08) !important;
}

body:not(.light-mode) .navbar a {
  color: var(--white) !important;
}

body:not(.light-mode) .navbar a:hover {
  color: var(--primary-blue) !important;
}

body {
  background-color: var(--navy) !important;
  color: var(--white) !important;
  transition: background-color 0.5s, color 0.5s;
}

footer {
  background-color: var(--navy) !important;
  color: var(--white) !important;
  transition: color 0.5s;
}

body.light-mode {
  background-color: var(--white) !important;
  color: var(--primary-text) !important;
}

body.light-mode footer {
  background-color: var(--light-gray) !important;
  color: var(--primary-text) !important;
}

body.light-mode .bg-gray-900 {
  background-color: var(--white) !important;
  color: var(--primary-text) !important;
  border: 1px solid var(--border-gray) !important;
  box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
}

body.light-mode .bg-black {
  background-color: var(--white) !important;
  color: var(--primary-text) !important;
}

body.light-mode .bg-gray-800,
body.light-mode .bg-gray-700,
body.light-mode .bg-gray-100 {
  background-color: var(--light-gray) !important;
  color: var(--primary-text) !important;
}

body.light-mode .bg-white {
  background-color: var(--white) !important;
  color: var(--primary-text) !important;
}

body.light-mode .text-gray-400,
body.light-mode .text-gray-300,
body.light-mode .text-gray-500 {
  color: var(--secondary-text) !important;
}

body:not(.light-mode) .bg-gray-900 {
  background-color: var(--dark-card) !important;
  color: var(--white) !important;
}

body:not(.light-mode) .bg-gray-800 {
  background-color: var(--dark-surface) !important;
  color: var(--white) !important;
}

body:not(.light-mode) .bg-gray-700 {
  background-color: #334155 !important;
  color: var(--white) !important;
}

body:not(.light-mode) .bg-gray-100 {
  background-color: var(--dark-surface) !important;
  color: var(--white) !important;
}

body:not(.light-mode) .bg-white {
  background-color: var(--dark-card) !important;
  color: var(--white) !important;
}

.bg-black {
  background-color: var(--navy) !important;
  color: var(--white) !important;
}

.bg-gray-900 {
  background-color: var(--dark-card) !important;
  color: var(--white) !important;
}

.bg-gray-800 {
  background-color: var(--dark-surface) !important;
  color: var(--white) !important;
}

.bg-gray-700 {
  background-color: #334155 !important;
  color: var(--white) !important;
}

.bg-gray-100 {
  background-color: var(--dark-surface) !important;
  color: var(--white) !important;
}

.bg-white {
  background-color: var(--white) !important;
  color: var(--primary-text) !important;
}

.text-white {
  color: var(--white) !important;
}

.text-gray-400,
.text-gray-300,
.text-gray-500 {
  color: var(--secondary-text) !important;
}

.text-blue-300,
.text-blue-400,
.hover\:text-blue-400:hover,
.hover\:text-blue-300:hover {
  color: var(--primary-blue) !important;
}

.bg-blue-600,
.bg-blue-700,
.hover\:bg-blue-700:hover,
.hover\:bg-blue-800:hover,
.bg-blue-500 {
  background-color: var(--primary-blue) !important;
}

.hover\:bg-blue-700:hover,
.hover\:bg-blue-800:hover {
  background-color: var(--primary-hover) !important;
}

.bg-blue-100 {
  background-color: var(--light-gray) !important;
}

.text-blue-900 {
  color: var(--navy) !important;
}

.bg-purple-600,
.bg-purple-700,
.bg-purple-800,
.bg-purple-900,
.hover\:bg-purple-700:hover,
.hover\:bg-purple-800:hover,
.hover\:bg-purple-900:hover,
.bg-indigo-600,
.bg-indigo-700,
.hover\:bg-indigo-700:hover,
.hover\:bg-indigo-800:hover {
  background-color: var(--primary-blue) !important;
}

.hover\:bg-purple-700:hover,
.hover\:bg-purple-800:hover,
.hover\:bg-purple-900:hover,
.hover\:bg-indigo-700:hover,
.hover\:bg-indigo-800:hover {
  background-color: var(--primary-hover) !important;
}

.text-purple-300,
.text-purple-400,
.hover\:text-purple-400:hover,
.hover\:text-purple-300:hover,
.text-indigo-300,
.text-indigo-400 {
  color: var(--primary-blue) !important;
}

input,
textarea,
select {
  background-color: var(--white) !important;
  color: var(--primary-text) !important;
  border: 1px solid var(--border-gray) !important;
}

input:focus,
textarea:focus,
select:focus {
  border-color: var(--primary-blue) !important;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16) !important;
  outline: none !important;
}

.border-gray-500 {
  border-color: var(--border-gray) !important;
}

a {
  color: var(--primary-blue) !important;
}

a:hover {
  color: var(--primary-hover) !important;
}
</style>

.hover\:bg-blue-200:hover {
  background-color: #F5F5F7 !important;
}

.from-blue-900 {
  --tw-gradient-from: #1D3557 !important;
}

.to-blue-700 {
  --tw-gradient-to: #007AFF !important;
}

input,
textarea,
select {
  border: 1px solid #F5F5F7;
  background-color: #FFFFFF;
  color: #111827;
}

input:focus,
textarea:focus,
select:focus {
  border-color: #007AFF;
  outline: none;
  box-shadow: 0 0 0 2px rgba(0, 122, 255, 0.16);
}

a {
  color: #007AFF;
}

a:hover {
  color: #0066E6;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('themeToggle');
  if (toggle) {
    // Load saved theme
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'light') {
      document.body.classList.add('light-mode');
      toggle.checked = true;
    }

    toggle.addEventListener('change', () => {
      document.body.classList.toggle('light-mode', toggle.checked);
      // Save to localStorage
      localStorage.setItem('theme', toggle.checked ? 'light' : 'dark');
    });
  }
});
</script>


