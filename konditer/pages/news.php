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