<?php
session_start();

// Danh sách sản phẩm giả
$products = [
    1 => 'Áo',
    2 => 'Quần',
    3 => 'Giày'
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Thêm sản phẩm
if (isset($_GET['add'])) {
    $_SESSION['cart'][] = $_GET['add'];
}
?>

<h2>Sản phẩm</h2>
<ul>
<?php foreach ($products as $id => $name): ?>
    <li>
        <?= $name ?>
        <a href="?add=<?= $id ?>">Thêm vào giỏ</a>
    </li>
<?php endforeach; ?>
</ul>

<h2>Giỏ hàng</h2>
<ul>
<?php foreach ($_SESSION['cart'] as $item): ?>
    <li>Product ID: <?= $item ?></li>
<?php endforeach; ?>
</ul>
