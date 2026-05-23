<div class="home">
    <div class="slider">
        <div class="slide"><img src="uploads/slide1.jpg" width="980" height="400"></div>
        <div class="slide"><img src="uploads/slide2.jpg" width="980" height="400"></div>
    </div>
    <h1>Добро пожаловать в Кондитерский дом!</h1>
    <p>Мы печём самые вкусные торты и пирожные. Закажите прямо сейчас!</p>
    
    <h2>Наши товары</h2>
<div class="product-list">
    <?php
    $result = mysqli_query($link, "SELECT * FROM products");
    while($row = mysqli_fetch_assoc($result)) {
        echo '<div class="product-item">';
        echo '<img src="uploads/' . $row['image'] . '" width="200">';
        echo '<h3>' . $row['name'] . '</h3>';
        echo '<p>Цена: ' . $row['price'] . ' руб.</p>';
        echo '<a href="index.php?page=product&id=' . $row['id'] . '">Подробнее</a>';
        echo '</div>';
    }
    ?>

    </div>
    
    <div class="subscription">
        <h3>Подпишитесь на новости</h3>
        <form action="index.php?page=subscribe" method="post">
            <input type="email" name="email" placeholder="Ваш email" required>
            <button type="submit">Подписаться</button>
        </form>
        <?php
   
        if(isset($_SESSION['subscribe_message'])) {
            echo '<p>' . $_SESSION['subscribe_message'] . '</p>';
            unset($_SESSION['subscribe_message']);
        }
        ?>
    </div>
</div>