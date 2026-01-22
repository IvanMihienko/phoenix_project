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
        if(!$_SESSION['user']):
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
            <h1>Феникс PRO</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <a href="lessonpro_create.php" style="display: block; background: #0d1172; color: #fff; max-width: 200px; text-align: center; border-radius: 5px; padding: 10px 0; margin-top: 40px;">Создать задание</a>
            <?php
              require 'functions/connect.php';
              $result = $mysql->query("SELECT * FROM `lessons` WHERE `male`='pro' ORDER BY `id`");
              foreach ($result as $item){
            ?>
            <a href="lesson_pro.php?id=<?php echo $item['id'];?>" class="lesson-item">
              <div class="lesson-item__left">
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

    <?php endif; ?>

    <?php if($_SESSION['user']['status'] == 'Капитан'): ?>

    <div class="section-main pt-lessons">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Феникс PRO</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <?php
              require 'functions/connect.php';
              $result = $mysql->query("SELECT * FROM `lessons` WHERE `male`='pro' ORDER BY `id`");
              foreach ($result as $item){
            ?>
            <a href="lesson_pro.php?id=<?php echo $item['id'];?>" class="lesson-item">
              <div class="lesson-item__left">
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

    <?php endif; ?>

    <?php if($_SESSION['user']['status'] == 'Партнер'): ?>

    <div class="section-main pt-lessons">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Феникс PRO</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <?php
              require 'functions/connect.php';
              $result = $mysql->query("SELECT * FROM `lessons` WHERE `male`='pro' ORDER BY `id`");
              $user_login = $_SESSION['user']['login'];
              foreach ($result as $item){
                $lesson_id = $item['id'];
                $result2 = $mysql->query("SELECT * FROM `reviews` WHERE (`lesson`='$lesson_id') and (`login`='$user_login')");
                $reviews = $result2->fetch_assoc();
                if(count($reviews) == 0){
                  $active = 0;
                }
                else {
                  $q = 0;
                  foreach($result2 as $item2){
                    $review_result = $item2['result'];
                    if($review_result == 1){
                      $q = $q + 1;
                    }
                  }
                  if($q > 0){
                    $active = 1;
                  }
                  else {
                    $active = 0;
                  }
                }
            ?>
            <div class="lessonpro-item__wrap">
              <a href="lesson_pro.php?id=<?php echo $item['id'];?>" class="lesson-item" data-active="<?php echo $active;?>" data-id="<?php echo $item['id'];?>">
                <div class="lesson-item__left">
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