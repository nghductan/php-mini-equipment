<?php

$items = require __DIR__ . '/../src/Data/equipments.php';
require __DIR__ . '/../src/Helpers/functions.php';

// Thống kê
$totalItems = count($items);
$totalQuantity = getTotalQuantity($items);
$totalValue = getTotalValue($items);

$availableCount = count(getAvailableItems($items));
$outOfStockCount = count(getOutOfStockItems($items));
$lowStockCount = countByStatus($items, "Low stock");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Equipments</title>
</head>
<body>

<h1>Danh sách thiết bị</h1>

<!-- THỐNG KÊ -->
<h2>_____ THỐNG KÊ _____</h2>
<ul>
    <li>Tổng loại thiết bị: <?php echo $totalItems; ?></li>
    <li>Tổng số lượng: <?php echo $totalQuantity; ?></li>
    <li>Tổng giá trị kho: <?php echo $totalValue; ?>$</li>
    <li>Còn hàng: <?php echo $availableCount; ?></li>
    <li>Hết hàng: <?php echo $outOfStockCount; ?></li>
    <li>Sắp hết: <?php echo $lowStockCount; ?></li>
</ul>

<!-- DANH SÁCH -->
<h2>_____ Chi tiết thiết bị _______</h2>

<?php foreach ($items as $item): ?>
    <div style="border:1px solid black; padding:10px; margin:10px;">
        <p><b>Tên:</b> <?php echo $item['name']; ?></p>
        <p><b>Loại:</b> <?php echo $item['category']; ?></p>
        <p><b>Số lượng:</b> <?php echo $item['quantity']; ?></p>
        <p><b>Giá:</b> <?php echo $item['price']; ?>$</p>
        <p><b>Trạng thái:</b> <?php echo getStockStatus($item['quantity']); ?></p>
    </div>
<?php endforeach; ?>

</body>
</html>