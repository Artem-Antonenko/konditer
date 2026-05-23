// about.php
<h1>О нас</h1>
<p>История кондитерского дома начинается с 2005 года...</p>
<img src="uploads/production1.jpg" width="980">
<img src="uploads/production2.jpg" width="980">

// news.php
<h1>Новости</h1>
<?php
$news = get_news();
foreach($news as $item): ?>
    <div class="news-item">
        <h2><?= $item['title'] ?></h2>
        <span><?= $item['date'] ?></span>
        <p><?= $item['content'] ?></p>
    </div>
<?php endforeach; ?>

// contacts.php
<h1>Контакты</h1>
<p>Адрес: г. Калининград, ул. Суворова, д. 10</p>
<p>Телефон: +7 (996) 123-45-67</p>
<iframe src="https://yandex.ru/map-widget/..." width="980" height="400"></iframe>
<h3>Форма обратной связи</h3>
<form action="send_feedback.php" method="post">
    <input type="text" name="name" placeholder="Ваше имя"><br>
    <textarea name="message" placeholder="Сообщение"></textarea><br>
    <button type="submit">Отправить</button>
</form>