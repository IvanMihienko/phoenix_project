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

    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Феникс LIVE</h1>
          </div>
        </div>

        <div class="row main-profile" style="border-bottom: none;">
          <div class="col-xs-12 col-md-10 profile-howmuch__items">
            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">
              <form action="#" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Кол-во касаний</h3>
                <input type="number" value="0" class="form-input" style="max-width: 120px;">
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <span class="counter-today">
                  0
                </span>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big">0</p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">
              <form action="#" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Отправлено видео/През приглашено</h3>
                <input type="number" value="0" class="form-input" style="max-width: 120px;">
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <span class="counter-today">
                  0
                </span>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big">0</p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">
              <form action="#" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Обратной связи получено</h3>
                <input type="number" value="0" class="form-input" style="max-width: 120px;">
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <span class="counter-today">
                  0
                </span>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big">0</p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">
              <form action="#" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">На 2-ую встречу приглашено</h3>
                <input type="number" value="0" class="form-input" style="max-width: 120px;">
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <span class="counter-today">
                  0
                </span>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big">0</p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">
              <form action="#" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Голдов продано</h3>
                <input type="number" value="0" class="form-input" style="max-width: 120px;">
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <span class="counter-today">
                  0
                </span>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big">0</p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">
              <form action="#" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Партнеров подключено</h3>
                <input type="number" value="0" class="form-input" style="max-width: 120px;">
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <span class="counter-today">
                  0
                </span>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big">0</p>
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