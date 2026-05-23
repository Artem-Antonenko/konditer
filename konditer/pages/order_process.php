<?php
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $comment = isset($_POST['comment']) ? $_POST['comment'] : '';
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    if(empty($name) || empty($phone) || $product_id <= 0) {
        echo "<h2>Ошибка: не все поля заполнены.</h2>";
        echo '<a href="javascript:history.back()">Вернуться назад</a>';
        exit;
    }
    
    // Отправка письма 
    $mail_sent = send_order($name, $phone, $comment, $product_id);
    if($mail_sent) {
        echo "<h2>Спасибо, $name! Мы свяжемся с вами в ближайшее время.</h2>";
        echo "<p>Ваш заказ на товар ID $product_id принят.</p>";
    } else {
        echo "<h2>Ошибка отправки заказа. Пожалуйста, позвоните нам.</h2>";
    }
    // Нет сохранения в БД
} else {
    header("Location: index.php");
    exit;
}
?>