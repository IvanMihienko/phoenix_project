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

    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Счетчик побед</h1>
          </div>
        </div>

        <?php
          $user_login = $_SESSION['user']['login'];
          $day = $_GET['day'];
          $month = $_GET['month'];
          require 'functions/connect.php';
          $result = $mysql->query("SELECT * FROM `counter_review` WHERE (`login`='$user_login') and (`day`='$day') and (`month`='$month')");
          $review = $result->fetch_assoc();
        ?>

        <div class="row main-profile" style="border-bottom: none;">
          <div class="col-xs-12 col-md-10 profile-howmuch__items">
            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">
              <form action="functions/count/add_water.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Вода</h3>
                <select name="add_water" id="add-water">
                  <option value="0.1">100 мл</option>
                  <option value="0.2">200 мл</option>
                  <option value="0.3">300 мл</option>
                  <option value="0.4">400 мл</option>
                  <option value="0.5">500 мл</option>
                  <option value="0.6">600 мл</option>
                  <option value="0.7">700 мл</option>
                  <option value="0.8">800 мл</option>
                  <option value="0.9">900 мл</option>
                  <option value="1">1 л</option>  
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <span class="counter-today">
                  <?php
                    if(isset($review['water'])){
                      echo $review['water'];
                    }
                    else {
                      echo 0;
                    } 
                  ?>
                </span>
              литров</p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['water'] ?> литров</p>
            </div>


            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_dush.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Ледяной душ</h3>
                <select name="add_dush" id="add-dush">
                  <option value="1">1</option>
                  <option value="2">2</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['dush'])){
                    echo $review['dush'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['dush'] ?></p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_prised.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Приседания</h3>
                <select name="add_prised" id="add-prised">
                  <option value="10">10</option>
                  <option value="11">11</option>
                  <option value="12">12</option>
                  <option value="13">13</option>
                  <option value="14">14</option>
                  <option value="15">15</option>
                  <option value="16">16</option>
                  <option value="17">17</option>
                  <option value="18">18</option>
                  <option value="19">19</option>
                  <option value="20">20</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['prised'])){
                    echo $review['prised'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['prised'] ?></p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_otjim.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Отжимания</h3>
                <select name="add_otjim" id="add-otjim">
                  <option value="5">5</option>
                  <option value="6">6</option>
                  <option value="7">7</option>
                  <option value="8">8</option>
                  <option value="9">9</option>
                  <option value="10">10</option>
                  <option value="11">11</option>
                  <option value="12">12</option>
                  <option value="13">13</option>
                  <option value="14">14</option>
                  <option value="15">15</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['otjim'])){
                    echo $review['otjim'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['otjim'] ?></p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_km.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Бег</h3>
                <select name="add_km" id="add-km">
                  <option value="0.1">100 м</option>
                  <option value="0.2">200 м</option>
                  <option value="0.3">300 м</option>
                  <option value="0.4">400 м</option>
                  <option value="0.5">500 м</option>
                  <option value="0.6">600 м</option>
                  <option value="0.7">700 м</option>
                  <option value="0.8">800 м</option>
                  <option value="0.9">900 м</option>
                  <option value="1">1 км</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['km'])){
                    echo $review['km'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
                км
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['km'] ?> км</p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_planka.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Планка</h3>
                <select name="add_planka" id="add-planka">
                  <option value="10">10 сек</option>
                  <option value="20">20 сек</option>
                  <option value="30">30 сек</option>
                  <option value="40">40 сек</option>
                  <option value="50">50 сек</option>
                  <option value="60">1 мин</option>
                  <option value="90">1 мин 30 сек</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['planka'])){
                    echo $review['planka'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
                сек
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['planka'] ?> сек</p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_press.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Пресс</h3>
                <select name="add_press" id="add-press">
                  <option value="1">1 мин</option>
                  <option value="5">5 мин</option>
                  <option value="8">8 мин</option>
                  <option value="10">10 мин</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['press'])){
                    echo $review['press'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
                мин
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['press'] ?> мин</p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_medit.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Медитации</h3>
                <select name="add_medit" id="add-medit">
                  <option value="1">1</option>
                  <option value="2">2</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['medit'])){
                    echo $review['medit'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['medit'] ?></p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_book.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Страницы книг</h3>
                <select name="add_book" id="add-book">
                  <option value="10">10 стр</option>
                  <option value="20">20 стр</option>
                  <option value="30">30 стр</option>
                  <option value="40">40 стр</option>
                  <option value="50">50 стр</option>
                  <option value="60">60 стр</option>
                  <option value="70">70 стр</option>
                  <option value="80">80 стр</option>
                  <option value="90">90 стр</option>
                  <option value="100">100 стр</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['book'])){
                    echo $review['book'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
                стр
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['book'] ?> стр</p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_compliment.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Комплименты</h3>
                <select name="add_compliment" id="add-compliment">
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['compliment'])){
                    echo $review['compliment'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
                
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['compliment'] ?></p>
            </div>

            <div class="main-profile__howmuch" style="margin-bottom: 30px;border: solid 1px rgba(0,0,0,.1); border-radius: 5px; padding: 20px;">  
              <form action="functions/count/add_musor.php" method="post">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'] ?>">
                <input type="hidden" name="counter_month" value="">
                <input type="hidden" name="counter_day" value="">
                <h3 style="margin: 0 0 20px;">Мусор</h3>
                <select name="add_musor" id="add-musor">
                  <option value="1">1 раз</option>
                  <option value="2">2 раза</option>
                  <option value="3">3 раза</option>
                  <option value="4">4 раза</option>
                  <option value="5">5 раз</option>
                </select>
                <button class="btn btn-primary" type="submit" style="margin-left: 20px;">Добавить</button>
              </form>

              <p class="main-profile__title">За сегодня:</p>
              <p class="main-profile__big">
                <?php
                  if(isset($review['musor'])){
                    echo $review['musor'];
                  }
                  else {
                    echo 0;
                  } 
                ?>
                раз
              </p>

              <p class="main-profile__title">Всего:</p>
              <p class="main-profile__big"><?php echo $_SESSION['user']['musor'] ?> раз</p>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- СЕССИЯ ЕСТЬ -->

    <?php
      endif;
    ?>

    <?php
      include 'footer.php';
    ?>
  </body>
</html>