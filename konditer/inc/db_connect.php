<?php

$db_host = 'localhost';
$db_user = 'konditer_user';
$db_pass = 'pass123';
$db_name = 'konditer_db';

$link = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$link) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}
mysqli_query($link, "SET NAMES latin1");
?>