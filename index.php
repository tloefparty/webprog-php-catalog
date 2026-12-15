<?php
// ---------- DATA ----------
$products = [
    ['name' => 'Strawberry Milk Tea',    'category' => 'Drinks',   'price' => 120.00,  'stock' => 25, 'emoji' => '🍓'],
    ['name' => 'Matcha Latte',           'category' => 'Drinks',   'price' => 145.00,  'stock' => 4,  'emoji' => '🍵'],
    ['name' => 'Iced Caramel Macchiato', 'category' => 'Drinks',   'price' => 160.00,  'stock' => 0,  'emoji' => '🧋'],
    ['name' => 'Pink Insulated Tumbler', 'category' => 'Tumblers', 'price' => 890.50,  'stock' => 8,  'emoji' => '🥤'],
    ['name' => 'Bear Glass Tumbler',     'category' => 'Tumblers', 'price' => 650.00,  'stock' => 3,  'emoji' => '🐻'],
    ['name' => 'Stainless Travel Tumbler','category' => 'Tumblers','price' => 1250.00, 'stock' => 0,  'emoji' => '✨'],
];

// ---------- FUNCTIONS ----------
// 1250 -> "₱1,250.00"
function formatPrice($amount) {
    return '₱' . number_format($amount, 2);
}

// total units 
function totalAvailableItems($items) {
    $count = 0;
    foreach ($items as $item) {
        $count += $item['stock'];
    }
    return $count;
}

// total php value of the stock on hand
function totalInventoryValue($items) {
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['stock'];
    }
    return $total;
}

// ---------- PAGE ----------
$pageTitle = "Juan's Cafe Store";
require 'header.php';
?>

<div class="flex flex-wrap gap-3 mb-6">
  <span class="bg-pink-100 stitch rounded-full px-4 py-2 font-semibold">
    Available items: <?= totalAvailableItems($products) ?>
  </span>
  <span class="bg-pink-100 stitch rounded-full px-4 py-2 font-semibold">
    Inventory value: <?= formatPrice(totalInventoryValue($products)) ?>
  </span>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
  <?php foreach ($products as $product): ?>
    <?php
      if ($product['stock'] == 0) {
          $badgeText = 'Out of Stock';
          $badgeClass = 'bg-red-500 text-white';
      } elseif ($product['stock'] <= 5) {
          $badgeText = 'Low Stock';
          $badgeClass = 'bg-amber-400 text-amber-950';
      } else {
          $badgeText = 'In Stock';
          $badgeClass = 'bg-green-500 text-white';
      }
    ?>
    <article class="bg-white stitch rounded-2xl p-4 flex flex-col <?= $product['stock'] == 0 ? 'opacity-70' : '' ?>">
      <div class="bg-pink-100 rounded-xl h-28 flex items-center justify-center text-5xl">
        <?= $product['emoji'] ?>
      </div>
      <span class="self-start mt-3 text-sm font-semibold bg-pink-200 text-pink-800 rounded-md px-2 py-0.5">
        <?= htmlspecialchars($product['category']) ?>
      </span>
      <h2 class="text-lg font-semibold mt-2"><?= htmlspecialchars($product['name']) ?></h2>
      <p class="text-xl font-bold text-pink-600"><?= formatPrice($product['price']) ?></p>
      <div class="mt-auto pt-3 flex items-center justify-between">
        <span class="text-sm font-semibold rounded-full px-3 py-1 <?= $badgeClass ?>"><?= $badgeText ?></span>
        <span class="text-sm"><?= $product['stock'] ?> left</span>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<?php require 'footer.php'; ?>
