<h1>Каталог</h1>
<?php

$res = mysqli_query($link, "SELECT * FROM products");
$products = [];
while($row = mysqli_fetch_assoc($res)) $products[] = $row;
?>
<div class="catalog">
    <?php foreach($products as $item): ?>
        <div class="catalog-item">
            <img src="uploads/<?= $item['image'] ?>" width="300" height="300">
            <h2><?= $item['name'] ?></h2>
            <p><?= $item['description'] ?></p>
            <span class="price"><?= $item['price'] ?> руб.</span>
            <a href="index.php?page=product&id=<?= $item['id'] ?>">Заказать</a>
        </div>
    <?php endforeach; ?>
</div>