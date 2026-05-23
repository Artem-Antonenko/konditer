<?php

session_start();
require_once '../inc/db_connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Управление сайтом</title>
    <style>body { font-family: monospace; }</style>
</head>
<body>
<h1>Панель администратора </h1>
<ul>
    <li><a href="?action=products">Список товаров</a></li>
    <li><a href="?action=add_product">Добавить товар</a></li>
    <li><a href="?action=orders">Заказы (нет БД – пусто)</a></li>
</ul>

<?php
$action = isset($_GET['action']) ? $_GET['action'] : '';

if($action == 'products') {
    $res = mysqli_query($link, "SELECT * FROM products");
    echo "<table border='1'>";
    while($row = mysqli_fetch_assoc($res)) {
        echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['price']}</td></tr>";
    }
    echo "</table>";
}
elseif($action == 'add_product') {
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = isset($_POST['name']) ? $_POST['name'] : '';
        $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
        $desc = isset($_POST['description']) ? $_POST['description'] : '';
        $image = isset($_POST['image']) ? $_POST['image'] : '';
        if(!empty($name) && $price > 0) {
            $sql = "INSERT INTO products (name, price, description, image) VALUES ('$name', '$price', '$desc', '$image')";
            if(mysqli_query($link, $sql)) {
                echo "<p>Товар добавлен!</p>";
            } else {
                echo "<p>Ошибка: " . mysqli_error($link) . "</p>";
            }
        } else {
            echo "<p>Заполните название и цену.</p>";
        }
    }
    ?>
    <form method="post">
        <input type="text" name="name" placeholder="Название"><br>
        <input type="text" name="price" placeholder="Цена"><br>
        <textarea name="description"></textarea><br>
        <input type="text" name="image" placeholder="Имя файла"><br>
        <button type="submit">Добавить</button>
    </form>
    <?php
}
?>
</body>
</html>