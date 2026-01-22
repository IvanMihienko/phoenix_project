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
      $lesson_id = $_GET['id'];
      require 'functions/connect.php';
      $result = $mysql->query("SELECT * FROM `lessons` WHERE `id` = '$lesson_id'");
      $lesson = $result->fetch_assoc();
    ?>

    <?php if($_SESSION['user']['status'] == 'Admin'): ?>
    
    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Редактор задания</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <div class="lesson-create__form">
              <form action="functions/edit_lessonpro.php" method="post">
                <input type="hidden" name="lesson_id" value="<?php echo $lesson_id;?>">
                <p class="input-label">Название</p>
                <input type="text" name="lesson_name" class="form-input" value="<?php echo $lesson['name'];?>" required>
                <p class="input-label">Описание</p>
                <textarea name="lesson_desc" id="lesson-desc" cols="30" rows="16" class="form-input" required><?php echo $lesson['text'];?></textarea>

                <button class="form-btn" type="submit">Отредактировать</button>
              </form>
            </div>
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