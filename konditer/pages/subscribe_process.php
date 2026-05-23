<?php
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    if(filter_var($email, FILTER_VALIDATE_EMAIL)) {
        subscribe_email($email); // имитация сохранения
        $_SESSION['subscribe_message'] = "Спасибо за подписку! (на самом деле email не сохранён)";
    } else {
        $_SESSION['subscribe_message'] = "Неверный формат email.";
    }
} else {
    $_SESSION['subscribe_message'] = "Ошибка: email не передан.";
}
// Перенаправляем обратно на главную
header("Location: index.php?page=home");
exit;
?>