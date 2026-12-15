<?php
// header.php 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? "Juan's Cafe Store") ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Fredoka', ui-rounded, system-ui, sans-serif; background: #ffe4ef; color: #6b3a4a; }
    .stitch { border: 2px dashed #f9a8d4; }
  </style>
</head>
<body class="min-h-screen p-3 sm:p-6">

<div class="max-w-5xl mx-auto bg-pink-200 border-4 border-pink-300 rounded-[2rem] p-3 sm:p-4">

  <header class="bg-pink-300 rounded-2xl border-2 border-dashed border-white p-4 sm:p-5 flex items-center gap-4">
    <img src="logo.png" alt="Juan's Cafe Store logo"
         class="h-20 w-20 sm:h-24 sm:w-24 shrink-0 rounded-full bg-white border-4 border-white object-contain">
    <div>
      <h1 class="inline-block bg-white text-pink-600 text-2xl sm:text-4xl font-bold rounded-full px-5 py-2">
        Juan's Cafe
      </h1>
      <p class="mt-2 text-white font-medium">Sweet drinks and cute tumblers</p>
    </div>
  </header>

  <main class="mt-3 bg-[#fffaf5] stitch rounded-2xl p-4 sm:p-6">
