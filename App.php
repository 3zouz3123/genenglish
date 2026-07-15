<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <?php include('includes/db.php'); ?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>AceEnglish</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>

</head>
<body class="bg-black text-white font-sans px-8">

  <!-- Navbar -->
  <?php include('navbar.php'); ?>
  <!-- Hero Section -->
  <section class="bg-black text-white py-16 text-center">
    <h1 class="text-5xl font-bold mb-4">Welcome to AceEnglish Platform</h1>
    <p class="mb-6 text-gray-400">Master English with our comprehensive courses and resources.</p>
<a href="books.php" class="bg-blue-600 px-6 py-3 rounded-lg hover:bg-blue-800 transition btn-effect">Buy your book now</a>
  </section>

  <!-- Featured Courses -->
  <section class="py-16">
    <div class="container mx-auto text-center">
      <h2 class="text-3xl font-bold mb-8">Academic years</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">


      <div class="bg-gray-900 rounded-lg overflow-hidden">
          <img src="assets/img/1st prep.jpeg" class="l-full h-64 object-contain"/>
          <div class="p-4 text-left">
            <h3 class="text-lg font-bold">First prep</h3>
            <div class="flex justify-between mt-4">
<a href="grade.php?id=4" class="bg-blue-600 px-4 py-2 rounded-md hover:bg-blue-700 btn-effect">View Details</a>            </div>
          </div>
        </div>


        <div class="bg-gray-900 rounded-lg overflow-hidden">
          <img src="assets/img/2nd prep.jpeg" class="w-full h-64 object-contain"/>
          <div class="p-4 text-left">
            <h3 class="text-lg font-bold">second prep</h3>
            <div class="flex justify-between mt-4">
<a href="grade.php?id=5" class="bg-blue-600 px-4 py-2 rounded-md hover:bg-blue-700 btn-effect">View Details</a>            </div>
          </div>
        </div>


        <div class="bg-gray-900 rounded-lg overflow-hidden">
          <img src="assets/img/3rd prep.jpeg" class="w-full h-64 object-contain"/>
          <div class="p-4 text-left">
            <h3 class="text-lg font-bold">third prep</h3>
            <div class="flex justify-between mt-4">
<a href="grade.php?id=6" class="bg-blue-600 px-4 py-2 rounded-md hover:bg-blue-700 btn-effect">View Details</a>            </div>
          </div>
        </div>

        <!-- Property 1 -->
        <div class="bg-gray-900 rounded-lg overflow-hidden">
          <img src="assets/img/1st sec.jpeg" class="w-full h-64 object-contain"/>
          <div class="p-4 text-left">
            <h3 class="text-lg font-bold">First Secondary</h3>
            <div class="flex justify-between mt-4">
<a href="grade.php?id=1" class="bg-blue-600 px-4 py-2 rounded-md hover:bg-blue-700 btn-effect">View Details</a>            </div>
          </div>
        </div>

        <!-- Property 2 -->
        <div class="bg-gray-900 rounded-lg overflow-hidden">
          <img src="assets/img/2nd sec.jpeg" class="w-full h-64 object-contain"/>
          <div class="p-4 text-left">
            <h3 class="text-lg font-bold">Second Secondary - General</h3>
            <div class="flex justify-between mt-4">
<a href="grade.php?id=2" class="bg-blue-600 px-4 py-2 rounded-md hover:bg-blue-700 btn-effect">View Details</a>            </div>
          </div>
        </div>

        <!-- Property 2B -->
        <div class="bg-gray-900 rounded-lg overflow-hidden">
          <img src="assets/img/2nd sec bac.jpeg" class="w-full h-64 object-contain"/>
          <div class="p-4 text-left">
            <h3 class="text-lg font-bold">Second Secondary - Baccalaureate</h3>
            <div class="flex justify-between mt-4">
<a href="grade.php?id=7" class="bg-blue-600 px-4 py-2 rounded-md hover:bg-blue-700 btn-effect">View Details</a>            </div>
          </div>
        </div>

        <!-- Property 3 -->
        <div class="bg-gray-900 rounded-lg overflow-hidden">
          <img src="assets/img/3rd sec.jpeg" class="w-full h-64 object-contain"/>
          <div class="p-4 text-left">
            <h3 class="text-lg font-bold">Third Secondary</h3>
            <div class="flex justify-between mt-4">
            <a href="grade.php?id=3" class="bg-blue-600 px-4 py-2 rounded-md hover:bg-blue-700 btn-effect">View Details</a>            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

 

    <footer class="bg-black text-white py-8">
   <div class="text-center">
    This platform was created to prepare students for all aspects of the General Secondary Education stage and beyond.
    <BR>
  Developed By <a href="https://www.instagram.com/3zouz_3/">KAREEM AZOUZ</a>
   </div>
    <p class="text-center mt-8 text-gray-400">&copy; 2026 AceEnglish. All rights reserved.</p>
  </footer>

  <script>
const letters = ["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "O", "P", "Q", "R", "S", "T", "U"];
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
    color: #fff; /* اللون الأبيض */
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
  

