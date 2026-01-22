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
      
      if(empty($_SESSION['user']) || (isset($_SESSION['user']['active']) && $_SESSION['user']['active'] == 0)):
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
        if($login_false == 'active') {
          $error_text = 'У Вас больше нет доступа. Обратитесь к администратору';
        }
        if($login_false == 'security') {
          $error_text = 'Ошибка безопасности. Обновите страницу и попробуйте снова.';
        }
      }
      $csrf_token = generateCsrfToken();
    ?>
    <div class="section-login">
      <div class="container">
        <div class="row">
          <div class="col-xs-12">
            <div class="form-wrap">
              <p class="form-title">Вход в систему</p>
              <p class="error-form" style="color: red; margin: 0 0 20px;"><?php echo $error_text;?></p>
              <form action="functions/auth.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                <p class="input-label">Эл. почта</p>
                <input type="email" name="user_mail" class="form-input" required>
                <div class="input-label">Пароль</div>
                <input type="password" name="user_password" class="form-input" required>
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
            <h1><?php echo $_SESSION['user']['name'] ?> <?php echo $_SESSION['user']['surname'] ?> - <span><?php echo $_SESSION['user']['status'] ?></span></h1>
          </div>
        </div>

        <div class="row main-profile">
          <div class="col-xs-12 col-md-4">
            <div class="img-wrap rel">
              <img src="img/uploads/<?php echo $_SESSION['user']['photo'] ?>" alt="">
              <div class="main-profile__exp">
                <div class="profile-exp__line" data-start="100" data-end="300"></div>
                 <span>Опыт: <b><?php echo $_SESSION['user']['experience'] ?></b></span>
              </div>
              <div class="level-shield"><?php echo $_SESSION['user']['level'] ?></div>
            </div>
            <p class="main-profile__title">Жизни:</p>
            <?php
              require 'functions/connect.php';
              $user_login = $_SESSION['user']['login'];
              $male = $_SESSION['user']['male'];
              $day = date("j");
              $month = date("n");
              $hearts = 3;
              $good = 0;
              $result = $mysql->query("SELECT * FROM `lessons` WHERE (`male`='$male') and (`time`='18')");
              foreach($result as $item){
                if($month > $item['month']){
                  $lesson_id = $item['id'];
                  $result2 = $mysql->query("SELECT * FROM `reviews` WHERE (`lesson`='$lesson_id') and (`login`='$user_login')");
                  $reviews = $result2->fetch_assoc();
                  if(count($reviews) == 0){
                    $hearts = $hearts - 1;
                  }
                  else {
                    foreach($result2 as $item){
                      if($item['result'] == 1){
                        $good = $good + 1;
                      }
                    }
                    if($good == 0){
                      $hearts = $hearts - 1;
                    }
                    $good = 0;
                  }
                }
                if($month == $item['month']){
                  if($day > $item['day']){
                    $lesson_id = $item['id'];
                    $result2 = $mysql->query("SELECT * FROM `reviews` WHERE (`lesson`='$lesson_id') and (`login`='$user_login')");
                    $reviews = $result2->fetch_assoc();
                    if(count($reviews) == 0){
                      $hearts = $hearts - 1;
                    }
                    else {
                      foreach($result2 as $item){
                        if($item['result'] == 1){
                          $good = $good + 1;
                        }
                      }
                      if($good == 0){
                        $hearts = $hearts - 1;
                      }
                      $good = 0;
                    }
                  }
                }
              }
              if($hearts < 0){
                $hearts = 0;
              }
              if($hearts > 3){
                $hearts = 3;
              }
              $mysql->query("UPDATE `users` SET `hearts`='$hearts' WHERE `login`='$user_login'");
            ?>
            <div class="heart-items" data-heart="<?php echo $_SESSION['user']['hearts'] ?>">
              <div class="heart-img">
                <img src="img/heart-icon.png" alt="">
              </div>
              <div class="heart-img">
                <img src="img/heart-icon.png" alt="">
              </div>
              <div class="heart-img">
                <img src="img/heart-icon.png" alt="">
              </div>
            </div>
          </div>
          <div class="col-xs-12 col-md-8">
            <div class="ability-items">
              <p class="main-profile__title">Показатели:</p>
              <p class="ability-item">
                <img src="img/strenght-icon.png" alt="">
                <span>Сила: <?php echo floor($_SESSION['user']['strength']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/energy-icon.png" alt="">
                <span>Выносливость: <?php echo floor($_SESSION['user']['energy']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/intel-icon.png" alt="">
                <span>Интеллект: <?php echo floor($_SESSION['user']['intel']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/mana-icon.png" alt="">
                <span>Мана: <?php echo floor($_SESSION['user']['mana']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/money-icon.png" alt="">
                <span>Богатство: <?php echo floor($_SESSION['user']['rich']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/karma-icon.png" alt="">
                <span>Карма: <?php echo floor($_SESSION['user']['karma']) ?></span>
              </p>
            </div>

            <div class="achievement-items">
              <p class="main-profile__title">Достижения:</p>
              <div class="achievement-item">
                <img src="img/close-icon.png" alt="">
              </div>
              <div class="achievement-item">
                <img src="img/close-icon.png" alt="">
              </div>
              <div class="achievement-item">
                <img src="img/close-icon.png" alt="">
              </div>
              <div class="achievement-item">
                <img src="img/close-icon.png" alt="">
              </div>
            </div>
          </div>
        </div>

        <div class="row main-profile">
          <div class=" col-xs-12 col-md-4">
            <p class="main-profile__title">Логин:</p>
            <p><?php echo htmlspecialchars($_SESSION['user']['login'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            <?php
              $user_captain = $_SESSION['user']['captain'] ?? null;
              $captain = null;
              if (!empty($user_captain)) {
                require 'functions/connect.php';
                $stmt = $mysql->prepare("SELECT * FROM `users` WHERE `telegram` = ? LIMIT 1");
                if ($stmt) {
                  $stmt->bind_param("s", $user_captain);
                  $stmt->execute();
                  $result8 = $stmt->get_result();
                  $captain = $result8->fetch_assoc();
                  $stmt->close();
                }
              }
            ?>
            <p class="main-profile__title">Капитан:</p>
            <?php if (!empty($captain)): ?>
              <p><a href="profile.php?login=<?php echo htmlspecialchars($captain['login'], ENT_QUOTES, 'UTF-8')?>"><?php echo htmlspecialchars($captain['name'] ?? '', ENT_QUOTES, 'UTF-8')?> <?php echo htmlspecialchars($captain['surname'] ?? '', ENT_QUOTES, 'UTF-8')?></a></p>
            <?php else: ?>
              <p>Не указан</p>
            <?php endif; ?>
            <p class="main-profile__title">Telegram:</p>
            <p><?php echo $_SESSION['user']['telegram'] ?> - <a href="tg://resolve?domain=<?php echo $_SESSION['user']['telegram'] ?>" target="_blank">Открыть чат</a></p>

            <a href="profile_edit.php" class="form-btn">Редактировать профиль</a>
          </div>
          <div class="col-xs-12 col-md-7 col-md-offset-1 profile-howmuch__items">
            <div class="main-profile__howmuch">
              <p class="main-profile__title">Воды выпито:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['water'], 0, '', ' ') ?> литров</p>
            </div>
            
            <div class="main-profile__howmuch">
              <p class="main-profile__title">Ледяных душей:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['dush'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Приседаний сделано:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['prised'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Отжиманий сделано:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['otjim'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Пресс:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['press'], 0, '', ' ') ?> мин</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Планок сделано:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['planka'], 0, '', ' ') ?> сек</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Километров пробежал(а):</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['km'], 0, '', ' ') ?> км</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Медитаций:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['medit'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Страниц:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['book'], 0, '', ' ') ?> стр</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Комплиментов:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['compliment'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Поднятно мусора:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['musor'], 0, '', ' ') ?> раз</p>
            </div>

            <!--<div class="main-profile__howmuch">
              <p class="main-profile__title">Кэшбэка получено:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['cashback'], 0, '', ' ') ?> рублей</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Голд карт продано:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['goldcard'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Денег заработано:</p>
              <p class="main-profile__big"><?php echo number_format($_SESSION['user']['money'], 0, '', ' ') ?> рублей</p>
            </div>-->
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