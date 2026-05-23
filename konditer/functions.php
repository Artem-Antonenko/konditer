<?php


// Подключение к БД
function db_connect_legacy() {
    $link = mysqli_connect('localhost', 'konditer_user', 'pass123', 'konditer_db');
    mysqli_set_charset($link, 'latin1'); // неправильная кодировка
    return $link;
}


function get_products_by_category($category) {
    $link = db_connect_legacy();
    $sql = "SELECT * FROM products WHERE category = '$category'"; 
    $res = mysqli_query($link, $sql);
    $products = [];
    while($row = mysqli_fetch_assoc($res)) {
        $products[] = $row;
    }
    mysqli_close($link);
    return $products;
}


function get_product_by_id($id) {
    $link = db_connect_legacy();
    $sql = "SELECT * FROM products WHERE id = $id"; 
    $res = mysqli_query($link, $sql);
    $product = mysqli_fetch_assoc($res);
    mysqli_close($link);
    return $product;
}


function send_order($name, $phone, $comment, $product_id) {
    $to = "order@konditer-house.ru";
    $subject = "Новый заказ с сайта";
    $message = "Имя: $name\nТелефон: $phone\nКомментарий: $comment\nТовар ID: $product_id";
    $headers = "From: no-reply@konditer-house.ru\r\n";
    return mail($to, $subject, $message, $headers);
}


function get_news() {
    $link = db_connect_legacy();
    $sql = "SELECT * FROM news ORDER BY date DESC";
    $res = mysqli_query($link, $sql);
    $news = [];
    while($row = mysqli_fetch_assoc($res)) {
        $news[] = $row;
    }
    mysqli_close($link); // добавлено закрытие
    return $news;
}


function subscribe_email($email) {
   
    $_SESSION['subscribe_email'] = $email;
    return true;
}
?>