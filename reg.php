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
      require 'functions/csrf.php';
      
      $error_text = '';
      $login_false = $_GET['login_false'] ?? '';
      if(!empty($login_false)){
        if($login_false == 'email') {
          $error_text = 'Пользователь с таким email уже зарегистрирован';
        }
        if($login_false == 'login') {
          $error_text = 'Пользователь с таким логином уже существует';
        }
        if($login_false == 'security') {
          $error_text = 'Ошибка безопасности. Обновите страницу и попробуйте снова.';
        }
        if($login_false == 'validation') {
          $error_text = 'Пожалуйста, заполните все обязательные поля.';
        }
        if($login_false == 'error') {
          $error_text = 'Произошла ошибка при регистрации. Попробуйте позже.';
        }
      }
      $csrf_token = generateCsrfToken();
    ?>
    <div class="section-login">
      <div class="container">
        <div class="row">
          <div class="col-xs-12">
            <div class="form-wrap">
              <p class="form-title">Регистрация</p>

              <p class="error-form" style="color: red; margin: 0 0 20px;"><?php echo $error_text;?></p>

              <form action="functions/registration.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                <p class="input-label">Эл. почта</p>
                <input type="email" name="user_mail" class="form-input" required>
                <p class="input-label">Имя</p>
                <input type="text" name="user_name" class="form-input" required>
                <p class="input-label">Фамилия</p>
                <input type="text" name="user_surname" class="form-input" required>
                <p class="input-label">Логин</p>
                <input type="text" name="user_login" class="form-input" required>
                <p class="input-label">Пол</p>
                <select name="user_male" id="user_male" class="form-input">
                  <option value="Пол" disabled>Пол</option>
                  <option value="Мужской">Мужской</option>
                  <option value="Женский">Женский</option>
                </select>
                <p class="input-label">Телефон</p>
                <input type="tel" name="user_phone" class="form-input" required>
                <p class="input-label">Логин в телеграм</p>
                <input type="text" name="user_telegram" class="form-input">
                <div class="input-label">Пароль</div>
                <input type="password" name="user_password" class="form-input" required>

                <button class="form-btn">Зарегистрироваться</button>
                <a href="index.php" class="login-link">Войти в систему</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php
      include 'footer.php';
    ?>
  </body>
</html>