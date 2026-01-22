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
      $user_profile = $_GET['login'];
      if($user_profile == $_SESSION['user']['login']){
        header('Location: index.php');
        exit();
      }
      require 'functions/connect.php';
      $result = $mysql->query("SELECT * FROM `users` WHERE `login` = '$user_profile'");
      $user = $result->fetch_assoc();
    ?>

    <?php if($_SESSION['user']['status'] == 'Admin'): ?>

    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1><?php echo $user['name'];?> <?php echo $user['surname'];?> - <span><?php echo $user['status'];?></span></h1>
          </div>
        </div>

        <div class="row main-profile">
          <div class="col-xs-12 col-md-4">
            <div class="img-wrap rel">
              <img src="img/uploads/<?php echo $user['photo'] ?>" alt="">
              <div class="main-profile__exp">
                <div class="profile-exp__line" data-start="100" data-end="300"></div>
                 <span>Опыт: <b><?php echo $user['experience'] ?></b></span>
              </div>
              <div class="level-shield"><?php echo $user['level'] ?></div>
            </div>
            <p class="main-profile__title">Жизни:</p>
            <?php
              require 'functions/connect.php';
              $user_login = $user['login'];
              $male = $user['male'];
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
            <div class="heart-items" data-heart="<?php echo $user['hearts'] ?>">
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
                <span>Сила: <?php echo floor($user['strength']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/energy-icon.png" alt="">
                <span>Выносливость: <?php echo floor($user['energy']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/intel-icon.png" alt="">
                <span>Интеллект: <?php echo floor($user['intel']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/mana-icon.png" alt="">
                <span>Мана: <?php echo floor($user['mana']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/money-icon.png" alt="">
                <span>Богатство: <?php echo floor($user['rich']) ?></span>
              </p>
              <p class="ability-item">
                <img src="img/karma-icon.png" alt="">
                <span>Карма: <?php echo floor($user['karma']) ?></span>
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
            <p><?php echo $user['login'];?></p>
            <?php
              $user_captain = $user['captain'];
              require 'functions/connect.php';
              $result8 = $mysql->query("SELECT * FROM `users` WHERE `telegram`='$user_captain'");
              $captain = $result8->fetch_assoc();
            ?>
            <p class="main-profile__title">Капитан:</p>
            <p><a href="profile.php?login=<?php echo $captain['login']?>"><?php echo $captain['name']?> <?php echo $captain['surname']?></a></p>
            <p class="main-profile__title">Telegram:</p>
            <p><?php echo $user['telegram'];?> - <a href="tg://resolve?domain=<?php echo $user['telegram'];?>" target="_blank">Открыть чат</a></p>

            <a href="profile_edit.php?login=<?php echo $user['login']?>" class="form-btn">Изменить данные</a>
          </div>
          <div class="col-xs-12 col-md-7 col-md-offset-1 profile-howmuch__items">
            <div class="main-profile__howmuch">
              <p class="main-profile__title">Воды выпито:</p>
              <p class="main-profile__big"><?php echo number_format($user['water'], 0, '', ' ') ?> литров</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Ледяных душей:</p>
              <p class="main-profile__big"><?php echo number_format($user['dush'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Приседаний сделано:</p>
              <p class="main-profile__big"><?php echo number_format($user['prised'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Отжиманий сделано:</p>
              <p class="main-profile__big"><?php echo number_format($user['otjim'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Пресс:</p>
              <p class="main-profile__big"><?php echo number_format($user['press'], 0, '', ' ') ?> мин</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Планок сделано:</p>
              <p class="main-profile__big"><?php echo number_format($user['planka'], 0, '', ' ') ?> сек</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Километров пробежал(а):</p>
              <p class="main-profile__big"><?php echo number_format($user['km'], 0, '', ' ') ?> км</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Медитаций:</p>
              <p class="main-profile__big"><?php echo number_format($user['medit'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Страниц:</p>
              <p class="main-profile__big"><?php echo number_format($user['book'], 0, '', ' ') ?> стр</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Комплиментов:</p>
              <p class="main-profile__big"><?php echo number_format($user['compliment'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Поднято мусора:</p>
              <p class="main-profile__big"><?php echo number_format($user['musor'], 0, '', ' ') ?> раз</p>
            </div>

            <!--<div class="main-profile__howmuch">
              <p class="main-profile__title">Кэшбэка получено:</p>
              <p class="main-profile__big"><?php echo number_format($user['cashback'], 0, '', ' ') ?> рублей</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Голд карт продано:</p>
              <p class="main-profile__big"><?php echo number_format($user['goldcard'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Денег заработано:</p>
              <p class="main-profile__big"><?php echo number_format($user['money'], 0, '', ' ') ?> рублей</p>
            </div>-->
          </div>
        </div>
      </div>
    </div>

    <?php else: ?>

    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1><?php echo $user['name'];?> <?php echo $user['surname'];?> - <span><?php echo $user['status'];?></span></h1>
          </div>
        </div>

        <div class="row main-profile">
          <div class="col-xs-12 col-md-4">
            <div class="img-wrap" style="background: url(img/uploads/<?php echo $user['photo'];?>) no-repeat center; background-size: cover; height: 280px; width: 100%;">
            </div>
            <p class="main-profile__exp">Опыт: <span><?php echo $user['experience'];?></span></p>
          </div>
          <div class="col-xs-12 col-md-8">
            <div class="ability-items">
              <p class="main-profile__title">Показатели:</p>
              <p class="ability-item">
                <img src="img/strenght-icon.png" alt="">
                <span>Сила: <?php echo floor($user['strength'])?></span>
              </p>
              <p class="ability-item">
                <img src="img/energy-icon.png" alt="">
                <span>Выносливость: <?php echo floor($user['energy'])?></span>
              </p>
              <p class="ability-item">
                <img src="img/intel-icon.png" alt="">
                <span>Интеллект: <?php echo floor($user['intel'])?></span>
              </p>
              <p class="ability-item">
                <img src="img/mana-icon.png" alt="">
                <span>Мана: <?php echo floor($user['mana'])?></span>
              </p>
              <p class="ability-item">
                <img src="img/money-icon.png" alt="">
                <span>Богатство: <?php echo floor($user['rich'])?></span>
              </p>
              <p class="ability-item">
                <img src="img/karma-icon.png" alt="">
                <span>Карма: <?php echo floor($user['karma'])?></span>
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
            <p><?php echo $user['login'];?></p>
            <?php
              $user_captain = $user['captain'];
              require 'functions/connect.php';
              $result8 = $mysql->query("SELECT * FROM `users` WHERE `telegram`='$user_captain'");
              $captain = $result8->fetch_assoc();
            ?>
            <p class="main-profile__title">Капитан:</p>
            <p><a href="profile.php?login=<?php echo $captain['login']?>"><?php echo $captain['name']?> <?php echo $captain['surname']?></a></p>
            <p class="main-profile__title">Telegram:</p>
            <p><?php echo $user['telegram'];?> - <a href="tg://resolve?domain=<?php echo $user['telegram'];?>" target="_blank">Открыть чат</a></p>

            <!--<a href="profile_edit.php" class="form-btn">Написать сообщение</a>-->
          </div>
          <!--<div class="col-xs-12 col-md-7 col-md-offset-1 profile-howmuch__items">
            <div class="main-profile__howmuch">
              <p class="main-profile__title">Воды выпито:</p>
              <p class="main-profile__big"><?php echo number_format($user['water'], 0, '', ' ') ?> литров</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Километров пробежал(а):</p>
              <p class="main-profile__big"><?php echo number_format($user['km'], 0, '', ' ') ?> км</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Приседаний сделано:</p>
              <p class="main-profile__big"><?php echo number_format($user['prised'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Отжиманий сделано:</p>
              <p class="main-profile__big"><?php echo number_format($user['otjim'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Планок сделано:</p>
              <p class="main-profile__big"><?php echo number_format($user['planka'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Ледяных душей:</p>
              <p class="main-profile__big"><?php echo number_format($user['dush'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Кэшбэка получено:</p>
              <p class="main-profile__big"><?php echo number_format($user['cashback'], 0, '', ' ') ?> рублей</p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Голд карт продано:</p>
              <p class="main-profile__big"><?php echo number_format($user['goldcard'], 0, '', ' ') ?></p>
            </div>

            <div class="main-profile__howmuch">
              <p class="main-profile__title">Денег заработано:</p>
              <p class="main-profile__big"><?php echo number_format($user['money'], 0, '', ' ') ?> рублей</p>
            </div>
          </div>-->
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