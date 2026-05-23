<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // приведение к int
if($id <= 0) {
    echo "<p>Некорректный идентификатор товара</p>";
    exit;
}
$sql = "SELECT * FROM products WHERE id = $id";
$res = mysqli_query($link, $sql);
if(!$res) {
    echo "<p>Ошибка запроса к базе данных</p>";
    exit;
}
$product = mysqli_fetch_assoc($res);
if(!$product) {
    echo "<p>Товар не найден</p>";
    exit;
}
?>
<h1><?= $product['name'] ?></h1>
<img src="uploads/<?= $product['image'] ?>" width="500">
<p><?= $product['description'] ?></p>
<p>Цена: <strong><?= $product['price'] ?> руб.</strong></p>

<h3>Форма заказа</h3>
<form action="index.php?page=order" method="post">
    <input type="hidden" name="product_id" value="<?= $id ?>">
    <label>Ваше имя: <input type="text" name="name" required></label><br>
    <label>Телефон: <input type="text" name="phone" required></label><br>
    <label>Комментарий: <textarea name="comment"></textarea></label><br>
    <button type="submit">Отправить заказ</button>
</form>