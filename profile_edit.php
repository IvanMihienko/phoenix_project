<!DOCTYPE html>
<html lang="ru">
  <head>
    <?php
      include 'header.php';
    ?>

  </head>
  <body>
      <?php
        require 'functions/session_init.php';
        if(empty($_SESSION['user'])):
      ?>

      <!-- СЕССИИ НЕТ -->

      <?php
        $error_text = '';
        $login_false = $_GET['login_false'] ?? '';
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
      $error_text = $_GET['error'] ?? '';
      if($error_text == 'security') {
        $error_text = 'Ошибка безопасности. Обновите страницу и попробуйте снова.';
      } elseif($error_text == 'validation') {
        $error_text = 'Пожалуйста, заполните все обязательные поля.';
      } elseif($error_text == 'upload') {
        $error_text = 'Ошибка загрузки файла.';
      } elseif($error_text == 'size') {
        $error_text = 'Файл слишком большой (максимум 5MB).';
      } elseif($error_text == 'type') {
        $error_text = 'Недопустимый тип файла.';
      } elseif($error_text == 'database') {
        $error_text = 'Ошибка базы данных. Попробуйте позже.';
      } elseif($error_text == 'move') {
        $error_text = 'Не удалось сохранить файл.';
      }
    ?>

    <?php if($_SESSION['user']['status'] == 'Admin'): ?>

    <?php
      if($_GET['login'] == ''){
        $user = $_SESSION['user'];
        require 'functions/connect.php';
        $result2 = $mysql->query("SELECT * FROM `users` WHERE (`status`='Капитан')or(`status`='Admin')");
      }
      else {
        $user_login = $_GET['login'];
        require 'functions/connect.php';
        $result = $mysql->query("SELECT * FROM `users` WHERE `login`='$user_login'");
        $user = $result->fetch_assoc();

        $result2 = $mysql->query("SELECT * FROM `users` WHERE (`status`='Капитан')or(`status`='Admin')");
      }

    ?>

    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Редактировать профиль - <?php echo $user['name'] ?> <?php echo $user['surname'] ?></h1>
          </div>
        </div>
        
        <?php
          require 'functions/csrf.php';
          $csrf_token = generateCsrfToken();
        ?>
        <form action="functions/edit_profile.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="user_login" value="<?php echo htmlspecialchars($user['login'], ENT_QUOTES, 'UTF-8'); ?>">
          <div class="row main-profile">
            <div class="col-xs-12 col-md-4">
              <div class="img-wrap">
                <img src="img/uploads/<?php echo $user['photo'] ?>" alt="">
              </div>
              <p class="input-label" style="margin-top: 25px;">Изменить фото:</p>
              <input type="file" name="user_photo" style="margin-top: 10px;">
            </div>
            <div class="col-xs-12 col-md-7 col-md-offset-1">
              <div class="profile-edit__form">
                  <p class="input-label">Статус</p>
                  <select name="user_status" id="user-status">
                    <option value="<?php echo $user['status']?>"><?php echo $user['status']?></option>
                    <option value="Игрок">Игрок</option>
                    <option value="Gold">Gold</option>
                    <option value="Партнер">Партнер</option>
                    <option value="Капитан">Капитан</option>
                    <option value="Admin">Админ</option>
                  </select>
                  <p class="input-label">Доступ к платформе</p>
                  <select name="user_active" id="user-active">
                    <option value="1">Есть</option>
                    <option value="0">Нет</option>
                  </select>
                  <p class="input-label">Имя</p>
                  <input type="text" name="user_name" class="form-input" value="<?php echo $user['name'] ?>" required>
                  <p class="input-label">Фамилия</p>
                  <input type="text" name="user_surname" class="form-input" value="<?php echo $user['surname'] ?>" required>
                  <p class="input-label">Пол</p>
                  <select name="user_male" id="user_male" class="form-input">
                    <option value="<?php echo $user['male'] ?>"><?php echo $user['male'] ?></option>
                    <option value="Мужской">Мужской</option>
                    <option value="Женский">Женский</option>
                  </select>
                  <p class="input-label">Телефон</p>
                  <input type="tel" name="user_phone" class="form-input" value="<?php echo $user['phone'] ?>" required>
                  <p class="input-label">Логин в телеграм</p>
                  <input type="text" name="user_telegram" class="form-input" value="<?php echo $user['telegram'] ?>" required>
                  <p class="input-label">Капитан</p>
                  <select name="user_captain" id="user-captain">
                    <option value="<?php echo $user['captain'] ?>"><?php echo $user['captain'] ?></option>
                    <?php
                      foreach($result2 as $item){
                    ?>
                    <option value="<?php echo $item['telegram']?>"><?php echo $item['telegram']?></option>
                    <?php
                      }
                    ?>
                  </select>
                  <!--<div class="input-label">Пароль</div>
                  <input type="password" name="user_password" class="form-input" value="<?php echo $user['password'] ?>" required>-->

                  <p class="error-form" style="color: red;"><?php echo $error_text;?></p>

                  <button class="form-btn">Сохранить изменения</button>
              </div>
            </div>
          </div>
        </form>

      </div>
    </div>

    <?php else:?>

    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Редактировать профиль - <?php echo $_SESSION['user']['name'] ?> <?php echo $_SESSION['user']['surname'] ?></h1>
          </div>
        </div>
        
        <form action="functions/edit_profile.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
          <div class="row main-profile">
            <div class="col-xs-12 col-md-4">
              <div class="img-wrap">
                <img src="img/uploads/<?php echo $_SESSION['user']['photo'] ?>" alt="">
              </div>
              <p class="input-label" style="margin-top: 25px;">Изменить фото:</p>
              <input type="file" name="user_photo" style="margin-top: 10px;">
            </div>
            <div class="col-xs-12 col-md-7 col-md-offset-1">
              <div class="profile-edit__form">
                  <input type="hidden" name="user_status" value="<?php echo $_SESSION['user']['status']?>">
                  <input type="hidden" name="user_active" value="<?php echo $_SESSION['user']['active']?>">
                  <p class="input-label">Имя</p>
                  <input type="text" name="user_name" class="form-input" value="<?php echo $_SESSION['user']['name'] ?>" required>
                  <p class="input-label">Фамилия</p>
                  <input type="text" name="user_surname" class="form-input" value="<?php echo $_SESSION['user']['surname'] ?>" required>
                  <p class="input-label">Пол</p>
                  <select name="user_male" id="user_male" class="form-input">
                    <option value="<?php echo $_SESSION['user']['male'] ?>"><?php echo $_SESSION['user']['male'] ?></option>
                    <option value="Мужской">Мужской</option>
                    <option value="Женский">Женский</option>
                  </select>
                  <p class="input-label">Телефон</p>
                  <input type="tel" name="user_phone" class="form-input" value="<?php echo $_SESSION['user']['phone'] ?>" required>
                  <p class="input-label">Логин в телеграм</p>
                  <input type="text" name="user_telegram" class="form-input" value="<?php echo $_SESSION['user']['telegram'] ?>" required>
                  <p class="input-label">Капитан</p>
                  <select name="user_captain" id="user-captain">
                    <option value="<?php echo $_SESSION['user']['captain'] ?>"><?php echo $_SESSION['user']['captain'] ?></option>
                    <?php
                      foreach($result2 as $item){
                    ?>
                    <option value="<?php echo $item['telegram']?>"><?php echo $item['telegram']?></option>
                    <?php
                      }
                    ?>
                  </select>
                  <!--<div class="input-label">Пароль</div>
                  <input type="password" name="user_password" class="form-input" value="<?php echo $_SESSION['user']['password'] ?>" required>-->

                  <p class="error-form" style="color: red;"><?php echo $error_text;?></p>

                  <button class="form-btn">Сохранить изменения</button>
              </div>
            </div>
          </div>
        </form>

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