<!DOCTYPE html>
<html lang="ru">
  <head>
    <?php
      include 'header.php';
    ?>

  </head>
  <body>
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

    <?php
      include 'footer.php';
    ?>
  </body>
</html>