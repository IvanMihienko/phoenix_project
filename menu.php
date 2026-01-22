<?php if($_SESSION['user']['status'] == 'Admin'): ?>
<div class="menu-left">
  <ul class="menu-left__nav">
    <li>
      <div class="img-wrap">
        <img src="img/uploads/<?php echo $_SESSION['user']['photo'] ?>" alt="">
      </div>
      <p><span>Вы вошли как:</span><?php echo $_SESSION['user']['name'] ?> <?php echo $_SESSION['user']['surname'] ?></p>
    </li>
    <li><a href="index.php"><img src="img/menu-icon1.png" alt="">Главная</a></li>
    <li><a href="lessons.php"><img src="img/menu-icon2.png" alt="">Задания</a></li>
    <li><a href="counter.php" class="counter-link"><img src="img/menu-icon6.png" alt="">Счетчик побед</a></li>
    <li><a href="rating.php?male=<?php echo $_SESSION['user']['male']?>"><img src="img/menu-icon4.png" alt="">Рейтинг</a></li>
    <li><a href="pro.php" class="menu-link__yellow"><img src="img/menu-icon8.png" alt="">Феникс PRO</a></li>
    <!--<li><a href="live.php"><img src="img/menu-icon2.png" alt="">Феникс LIVE</a></li>-->
    <li><a href="statistics.php?day=3&month=2&male=Мужской"><img src="img/menu-icon7.png" alt="">Статистика</a></li>
    <li><a href="users.php"><img src="img/menu-icon1.png" alt="">Участники</a></li>
    <li><a href="functions/exit.php"><img src="img/menu-icon5.png" alt="">Выход</a></li>
  </ul>

  <span class="menu-time">Местное время: <b></b></span>
</div>
<div class="menu-xs__link">
  <span></span>
  <p>Меню</p>
</div>
<?php endif; ?>

<?php if($_SESSION['user']['status'] == 'Капитан'): ?>
<div class="menu-left">
  <ul class="menu-left__nav">
    <li>
      <div class="img-wrap">
        <img src="img/uploads/<?php echo $_SESSION['user']['photo'] ?>" alt="">
      </div>
      <p><span>Вы вошли как:</span><?php echo $_SESSION['user']['name'] ?> <?php echo $_SESSION['user']['surname'] ?></p>
    </li>
    <li><a href="index.php"><img src="img/menu-icon1.png" alt="">Главная</a></li>
    <li><a href="lessons.php"><img src="img/menu-icon2.png" alt="">Задания</a></li>
    <li><a href="counter.php" class="counter-link"><img src="img/menu-icon6.png" alt="">Счетчик побед</a></li>
    <li><a href="rating.php?male=<?php echo $_SESSION['user']['male']?>"><img src="img/menu-icon4.png" alt="">Рейтинг</a></li>
    <li><a href="pro.php" class="menu-link__yellow"><img src="img/menu-icon8.png" alt="">Феникс PRO</a></li>
    <li><a href="statistics.php?day=3&month=2&male=Мужской"><img src="img/menu-icon7.png" alt="">Статистика</a></li>
    <li><a href="functions/exit.php"><img src="img/menu-icon5.png" alt="">Выход</a></li>
  </ul>

  <span class="menu-time">Местное время: <b></b></span>
</div>
<div class="menu-xs__link">
  <span></span>
  <p>Меню</p>
</div>
<?php endif; ?>

<?php if(($_SESSION['user']['status'] != 'Капитан')and($_SESSION['user']['status'] != 'Admin')): ?>
<div class="menu-left">
  <ul class="menu-left__nav">
    <li>
      <div class="img-wrap">
        <img src="img/uploads/<?php echo $_SESSION['user']['photo'] ?>" alt="">
      </div>
      <p><span>Вы вошли как:</span><?php echo $_SESSION['user']['name'] ?> <?php echo $_SESSION['user']['surname'] ?></p>
    </li>
    <li><a href="index.php"><img src="img/menu-icon1.png" alt="">Главная</a></li>
    <li><a href="lessons.php"><img src="img/menu-icon2.png" alt="">Задания</a></li>
    <li><a href="counter.php" class="counter-link"><img src="img/menu-icon6.png" alt="">Счетчик побед</a></li>
    <li><a href="rating.php?male=<?php echo $_SESSION['user']['male']?>"><img src="img/menu-icon4.png" alt="">Рейтинг</a></li>
    <!--<li><a href="pro.php" class="menu-link__yellow"><img src="img/menu-icon8.png" alt="">Феникс PRO</a></li>-->
    <li><a href="functions/exit.php"><img src="img/menu-icon5.png" alt="">Выход</a></li>
  </ul>

  <span class="menu-time">Местное время: <b></b></span>
</div>
<div class="menu-xs__link">
  <span></span>
  <p>Меню</p>
</div>
<?php endif; ?>