<?php

session_start();
require_once 'functions.php';
require_once 'inc/db_connect.php';

// Определяем действие по параметру page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0; 


?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Кондитерский дом — торты на заказ</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
    <script src="script.js"></script>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <div class="logo">
            <a href="index.php"><img src="uploads/logo.png" alt="Логотип" width="200"></a>
        </div>
        <div class="menu">
            <ul>
                <li><a href="index.php?page=home">Главная</a></li>
                <li><a href="index.php?page=about">О нас</a></li>
                <li><a href="index.php?page=catalog">Каталог</a></li>
                <li><a href="index.php?page=news">Новости</a></li>
                <li><a href="index.php?page=contacts">Контакты</a></li>
            </ul>
        </div>
    </div>
    <div class="content">
        <?php
      
        if ($page == 'home') {
            include 'pages/home.php';
        } elseif ($page == 'about') {
            include 'pages/about.php';
        } elseif ($page == 'catalog') {
            include 'pages/catalog.php';
        } elseif ($page == 'product') {
            include 'pages/product.php';
        } elseif ($page == 'news') {
            include 'pages/news.php';
        } elseif ($page == 'contacts') {
            include 'pages/contacts.php';
        } elseif ($page == 'order') {
            include 'pages/order_process.php';
        } elseif ($page == 'subscribe') {
            include 'pages/subscribe_process.php';
        } else {
            echo '<h1>Страница не найдена</h1><p>Вернитесь на <a href="index.php">главную</a>.</p>';
        }
        ?>
    </div>
    <div class="footer">
        <p>© 2019-2023 Кондитерский дом. Все права защищены.</p>
        <p>Сайт работает на самописной CMS</p>
    </div>
</div>
</body>
</html>