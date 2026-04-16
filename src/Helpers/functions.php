<?php

// 1. Trạng thái tồn kho
function getStockStatus($quantity) {
    if ($quantity <= 0) return "Out of stock";
    if ($quantity <= 2) return "Low stock";
    return "Available";
}

// 2. Tổng số lượng
function getTotalQuantity($items) {
    $total = 0;
    foreach ($items as $item) {
        $total += $item['quantity'];
    }
    return $total;
}

// 3. Tổng giá trị kho
function getTotalValue($items) {
    $total = 0;
    foreach ($items as $item) {
        $total += $item['quantity'] * $item['price'];
    }
    return $total;
}

// 4. Lọc còn hàng
function getAvailableItems($items) {
    $result = [];
    foreach ($items as $item) {
        if ($item['quantity'] > 0) {
            $result[] = $item;
        }
    }
    return $result;
}

// 5. Lọc hết hàng
function getOutOfStockItems($items) {
    $result = [];
    foreach ($items as $item) {
        if ($item['quantity'] == 0) {
            $result[] = $item;
        }
    }
    return $result;
}

// 6. Lọc theo category
function filterByCategory($items, $category) {
    $result = [];
    foreach ($items as $item) {
        if ($item['category'] == $category) {
            $result[] = $item;
        }
    }
    return $result;
}

// 7. Tìm kiếm theo tên
function searchByName($items, $keyword) {
    $result = [];
    foreach ($items as $item) {
        if (stripos($item['name'], $keyword) !== false) {
            $result[] = $item;
        }
    }
    return $result;
}

// 8. Đếm theo trạng thái
function countByStatus($items, $status) {
    $count = 0;
    foreach ($items as $item) {
        if (getStockStatus($item['quantity']) == $status) {
            $count++;
        }
    }
    return $count;
}