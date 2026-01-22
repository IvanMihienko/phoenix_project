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

    <?php if($_SESSION['user']['status'] == 'Admin'): ?>
    
    <div class="section-main pt-lessons">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Список заданий</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <a href="lesson_create.php" style="display: block; background: #0d1172; color: #fff; max-width: 200px; text-align: center; border-radius: 5px; padding: 10px 0; margin-top: 40px;">Создать задание</a>
            <h3 style="margin-top: 40px;">Для мужчин:</h3>
            <?php
              require 'functions/connect.php';
              $result = $mysql->query("SELECT * FROM `lessons` WHERE `male`='Мужской' ORDER BY `id`");
              foreach ($result as $item){
            ?>
            <a href="lesson.php?id=<?php echo $item['id'];?>" class="lesson-item" data-day="<?php echo $item['day'];?>" data-month="<?php echo $item['month'];?>" data-time="<?php echo $item['time'];?>">
              <div class="lesson-item__left">
                <span class="lesson-item__day"><?php echo $item['day'];?>.0<?php echo $item['month'];?> - <?php echo $item['time'];?>:00</span>
                <p class="lesson-item__title"><?php echo $item['name'];?></p>
              </div>

              <div class="lesson-item__right">
                <button class="form-btn">Открыть</button>
              </div>
            </a>
            <?php
              };
            ?>
            <h3 style="margin-top: 40px;">Для женщин:</h3>
            <?php
              $result = $mysql->query("SELECT * FROM `lessons` WHERE `male`='Женский' ORDER BY `id`");
              foreach ($result as $item){
            ?>
            <a href="lesson.php?id=<?php echo $item['id'];?>" class="lesson-item" data-day="<?php echo $item['day'];?>" data-month="<?php echo $item['month'];?>" data-time="<?php echo $item['time'];?>">
              <div class="lesson-item__left">
                <span class="lesson-item__day"><?php echo $item['day'];?>.<?php echo $item['month'];?> - <?php echo $item['time'];?>:00</span>
                <p class="lesson-item__title"><?php echo $item['name'];?></p>
              </div>

              <div class="lesson-item__right">
                <button class="form-btn">Открыть</button>
              </div>
            </a>
            <?php
              };
            ?>
          </div>
        </div>
      </div>
    </div>

    <?php else: ?>

    <div class="section-main pt-lessons">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Список заданий</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <?php
              require 'functions/connect.php';
              $user_male = $_SESSION['user']['male'];
              $result = $mysql->query("SELECT * FROM `lessons` WHERE `male`='$user_male' ORDER BY `id`");
              foreach ($result as $item){
            ?>
            <div class="lesson-item__wrap">
              <a href="lesson.php?id=<?php echo $item['id'];?>" class="lesson-item" data-day="<?php echo $item['day'];?>" data-month="<?php echo $item['month'];?>" data-time="<?php echo $item['time'];?>">
                <div class="lesson-item__left">
                  <span class="lesson-item__day"><?php echo $item['day'];?>.<?php echo $item['month'];?> - <?php echo $item['time'];?>:00</span>
                  <p class="lesson-item__title"><?php echo $item['name'];?></p>
                </div>

                <div class="lesson-item__right">
                  <button class="form-btn">Открыть</button>
                </div>
              </a>
            </div>
            <?php
              };
            ?>
          </div>
        </div>
      </div>
    </div>

    <?php endif; ?>

    <!-- СЕССИЯ ЕСТЬ -->

    <?php
      endif;
    ?>

    <?php
      include 'footer.php';
    ?>
  </body>
</html>