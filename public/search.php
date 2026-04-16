<?php

$items = require __DIR__ . '/../src/Data/equipments.php';
require __DIR__ . '/../src/Helpers/functions.php';

// ===== INPUT =====
$keyword = $_GET['keyword'] ?? '';
$category = $_GET['category'] ?? '';
$status = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? '';

// ===== FILTER =====
$result = $items;

// 1. Search theo tên
if ($keyword !== '') {
    $result = array_filter($result, function ($item) use ($keyword) {
        return stripos($item['name'], $keyword) !== false;
    });
}

// 2. Lọc theo category
if ($category !== '') {
    $result = array_filter($result, function ($item) use ($category) {
        return $item['category'] === $category;
    });
}

// 3. Lọc theo trạng thái
if ($status !== '') {
    $result = array_filter($result, function ($item) use ($status) {
        return getStockStatus($item['quantity']) === $status;
    });
}

// ===== SORT =====
if ($sort === 'price_asc') {
    usort($result, fn($a, $b) => $a['price'] <=> $b['price']);
}
if ($sort === 'price_desc') {
    usort($result, fn($a, $b) => $b['price'] <=> $a['price']);
}
if ($sort === 'quantity_asc') {
    usort($result, fn($a, $b) => $a['quantity'] <=> $b['quantity']);
}
if ($sort === 'quantity_desc') {
    usort($result, fn($a, $b) => $b['quantity'] <=> $a['quantity']);
}

// reset index
$result = array_values($result);

// ===== THỐNG KÊ =====
$totalResult = count($result);
$totalQuantity = getTotalQuantity($result);
$totalValue = getTotalValue($result);
$availableCount = count(getAvailableItems($result));

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Search Equipment</title>
</head>
<body>

<h1>______ Search Equipment ______</h1>
<a href="index.php" 
   style="display:inline-block; margin-bottom:15px; padding:8px 12px; background:#333; color:#fff; text-decoration:none;">
   ⬅️ Back to Home
</a>

<!-- ===== FORM ===== -->
<form method="GET" style="margin-bottom:20px;">

    <input type="text" name="keyword" placeholder="Search name..."
           value="<?php echo htmlspecialchars($keyword); ?>">

    <select name="category">
        <option value="">All Category</option>
        <option value="Electronics">Electronics</option>
        <option value="Furniture">Furniture</option>
        <option value="Accessories">Accessories</option>
    </select>

    <select name="status">
        <option value="">All Status</option>
        <option value="Available">Available</option>
        <option value="Low stock">Low stock</option>
        <option value="Out of stock">Out of stock</option>
    </select>

    <select name="sort">
        <option value="">Sort</option>
        <option value="price_asc">Price ↑</option>
        <option value="price_desc">Price ↓</option>
        <option value="quantity_asc">Quantity ↑</option>
        <option value="quantity_desc">Quantity ↓</option>
    </select>

    <button type="submit">Search</button>

</form>

<!-- ===== THỐNG KÊ ===== -->
<h2>______ Statistics ______</h2>
<ul>
    <li>Total result: <?php echo $totalResult; ?></li>
    <li>Total quantity: <?php echo $totalQuantity; ?></li>
    <li>Total value: <?php echo $totalValue; ?>$</li>
    <li>Available: <?php echo $availableCount; ?></li>
</ul>

<!-- ===== KẾT QUẢ ===== -->
<h2>______ Result ______</h2>

<?php if ($totalResult === 0): ?>
    <p style="color:red;">❌ No result found</p>
<?php endif; ?>

<?php foreach ($result as $item): ?>
    <div style="border:1px solid black; margin:10px; padding:10px;">

        <p><b>Name:</b> <?php echo $item['name']; ?></p>
        <p><b>Category:</b> <?php echo $item['category']; ?></p>
        <p><b>Quantity:</b> <?php echo $item['quantity']; ?></p>
        <p><b>Price:</b> <?php echo $item['price']; ?>$</p>

        <p><b>Status:</b>
            <?php
                $s = getStockStatus($item['quantity']);
                if ($s == "Available") echo "<span style='color:green;'>$s</span>";
                elseif ($s == "Low stock") echo "<span style='color:orange;'>$s</span>";
                else echo "<span style='color:red;'>$s</span>";
            ?>
        </p>

    </div>
<?php endforeach; ?>

</body>
</html>