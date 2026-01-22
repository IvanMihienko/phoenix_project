<!DOCTYPE html>
<html lang="ru">
  <head>
    <?php
      include 'header.php';
    ?>

  </head>
  <body>
      <?php
        session_start();
        if((!$_SESSION['user'])or($_SESSION['user']['active'] == 0)):
      ?>

      <!-- СЕССИИ НЕТ -->

      <?php
        $error_text = '';
        $login_false = $_GET['login_false'];
        if(!empty($login_false)){
          if($login_false == 'email') {
            $error_text = 'Неверный E-mail';
          }
          if($login_false == 'password') {
            $error_text = 'Неверный пароль';
          }
          if($login_false == 'active') {
            $error_text = 'У Вас больше нет доступа. Обратитесь к администратору';
          }
        }
      ?>
      <div class="section-login">
        <div class="container">
          <div class="row">
            <div class="col-xs-12">
              <div class="form-wrap">
                <p class="form-title">Вход в систему</p>
                <form action="functions/auth.php" method="post">
                  <p class="input-label">Эл. почта</p>
                  <input type="email" name="user_mail" class="form-input" required>
                  <div class="input-label">Пароль</div>
                  <input type="password" name="user_password" class="form-input" required>

                  <p class="error-form" style="color: red; margin: 0;"><?php echo $error_text;?></p>

                  <button class="form-btn">Войти</button>
                  <a href="reg.php" class="login-link">Зарегистрироваться</a>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>

       <!-- СЕССИИ НЕТ -->

    <?php else:?>

    <!-- СЕССИЯ ЕСТЬ -->
    <?php
      include 'menu.php';
    ?>

    <?php if(($_SESSION['user']['status'] == 'Admin')or($_SESSION['user']['status'] == 'Капитан')): ?>
    
    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Рейтинг участников</h1>
          </div>
        </div>
        <?php
          $male = $_GET['male'] ?? '';
          $sort = $_GET['sort'] ?? '';
          if(($sort == 'experience')or($sort == '')){
            $sort_name = 'Опыт';
          }
          if($sort == 'level'){
            $sort_name = 'Уровень';
          }
          if($sort == 'strength'){
            $sort_name = 'Сила';
          }
          if($sort == 'energy'){
            $sort_name = 'Выносливость';
          }
          if($sort == 'mana'){
            $sort_name = 'Мана';
          }
          if($sort == 'karma'){
            $sort_name = 'Карма';
          }
          if($sort == 'rich'){
            $sort_name = 'Богатство';
          }
          if($sort == 'money'){
            $sort_name = 'Деньги';
          }
          if($sort == 'cashback'){
            $sort_name = 'Кэшбэк';
          }
          if($sort == 'goldcard'){
            $sort_name = 'Голд карты';
          }
        ?>

        <div class="row">
          <div class="col-xs-12">
            <div class="statistics-cont">
              <div class="sort-links">
                <a href="rating.php?male=Мужской&sort=<?php echo $sort;?>" class="btn btn-primary">Мужчины</a>
                <a href="rating.php?male=Женский&sort=<?php echo $sort;?>" class="btn btn-primary">Женщины</a>
              </div>
              <div class="statistics-header rating-header">
                <h3 class="sort-list__link rel" data-show="0" style="cursor: pointer;">
                  Сортировать по:
                  <img src="img/sort-down.png" alt="" width="14px">
                  <ul class="sort-list">
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=experience">Опыт</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=strength">Сила</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=energy">Выносливость</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=mana">Мана</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=money">Денег заработано</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=cashback">Кэшбэка получено</a></li>
                  </ul>    
                </h3>
                <p>
                  <span style="width: auto; text-align: right; padding-right: 20px;"><?php echo $sort_name;?></span>
                </p>
              </div>
              <?php
                require 'functions/connect.php';
                if($male == ''){
                  if($sort == ''){
                    $result = $mysql->query("SELECT * FROM `users` ORDER BY `experience` DESC");
                    $sort = 'experience';
                  }
                  else {
                    $result = $mysql->query("SELECT * FROM `users` ORDER BY `$sort` DESC");
                  }
                }
                else{
                  if($sort == ''){
                    $result = $mysql->query("SELECT * FROM `users` WHERE `male`='$male' ORDER BY `experience` DESC");
                    $sort = 'experience';
                  }
                  else {
                    $result = $mysql->query("SELECT * FROM `users` WHERE `male`='$male' ORDER BY `$sort` DESC");
                  }
                }
                foreach ($result as $item){
              ?>
              <div class="statistics-items rating-items">
                <a href="profile.php?login=<?php echo $item['login']?>" class="statistics-item">
                  <div class="statistics-item__img">
                    <img src="img/uploads/<?php echo $item['photo']?>" alt="">
                  </div>
                  <p class="lesson-review__name">
                    <?php echo $item['login']?><br><?php echo $item['name']?> <?php echo $item['surname']?>
                  </p>
                </a>
                <div class="statistics-results">
                  <span style="background: none; color: #1e1e1e; text-align: right; width: auto; padding-right: 20px;"><?php echo $item[$sort];?></span>
                </div>
              </div>
              <?php
                };
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php else: ?>

    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Рейтинг участников</h1>
          </div>
        </div>
        <?php
          $male = $_GET['male'] ?? '';
          $sort = $_GET['sort'] ?? '';
          if(($sort == 'experience')or($sort == '')){
            $sort_name = 'Опыт';
          }
          if($sort == 'level'){
            $sort_name = 'Уровень';
          }
          if($sort == 'strength'){
            $sort_name = 'Сила';
          }
          if($sort == 'energy'){
            $sort_name = 'Выносливость';
          }
          if($sort == 'mana'){
            $sort_name = 'Мана';
          }
          if($sort == 'karma'){
            $sort_name = 'Карма';
          }
          if($sort == 'rich'){
            $sort_name = 'Богатство';
          }
          if($sort == 'money'){
            $sort_name = 'Деньги';
          }
          if($sort == 'cashback'){
            $sort_name = 'Кэшбэк';
          }
          if($sort == 'goldcard'){
            $sort_name = 'Голд карты';
          }
        ?>

        <div class="row">
          <div class="col-xs-12">
            <div class="statistics-cont">
              <div class="statistics-header">
                <h3 class="sort-list__link rel" data-show="0" style="cursor: pointer;">
                  Сортировать по:
                  <img src="img/sort-down.png" alt="" width="14px">
                  <ul class="sort-list">
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=experience">Опыт</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=strength">Сила</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=energy">Выносливость</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=mana">Мана</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=money">Денег заработано</a></li>
                    <li><a href="rating.php?male=<?php echo $male;?>&sort=cashback">Кэшбэка получено</a></li>
                  </ul>    
                </h3>
                <p>
                  <span style="width: auto; text-align: right; padding-right: 13px; font-family: 'Museo500'"><?php echo $sort_name;?></span>
                </p>
              </div>
              <?php
                require 'functions/connect.php';
                if($male == ''){
                  if($sort == ''){
                    $result = $mysql->query("SELECT * FROM `users` WHERE (`status`!='Admin')and(`status`!='Капитан') ORDER BY `experience` DESC");
                    $sort = 'experience';
                  }
                  else {
                    $result = $mysql->query("SELECT * FROM `users` WHERE (`status`!='Admin')and(`status`!='Капитан') ORDER BY `$sort` DESC");
                  }
                }
                else{
                  if($sort == ''){
                    $result = $mysql->query("SELECT * FROM `users` WHERE (`status`!='Admin')and(`status`!='Капитан')and(`male`='$male') ORDER BY `experience` DESC");
                    $sort = 'experience';
                  }
                  else {
                    $result = $mysql->query("SELECT * FROM `users` WHERE (`status`!='Admin')and(`status`!='Капитан')and(`male`='$male') ORDER BY `$sort` DESC");
                  }
                }
                foreach ($result as $item){
              ?>
              <div class="statistics-items rating-items">
                <a href="profile.php?login=<?php echo $item['login']?>" class="statistics-item">
                  <div class="statistics-item__img">
                    <img src="img/uploads/<?php echo $item['photo']?>" alt="">
                  </div>
                  <p class="lesson-review__name">
                    <?php echo $item['login']?><br><?php echo $item['name']?> <?php echo $item['surname']?>
                  </p>
                </a>
                <div class="statistics-results">
                  <span style="background: none; color: #1e1e1e; text-align: right; width: auto; padding-right: 20px;"><?php echo $item[$sort];?></span>
                </div>
              </div>
              <?php
                };
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php endif;?>

    <!-- СЕССИЯ ЕСТЬ -->

    <?php
      endif;
    ?>

    <?php
      include 'footer.php';
    ?>
  </body>
</html>