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
            <h1>Список участников</h1>
          </div>
        </div>

        <?php
          require 'functions/connect.php';
          $result = $mysql->query("SELECT * FROM `users` WHERE `login`!='' ORDER BY `id` DESC");
          $users_num = $result->num_rows;
        ?>

        <div class="row">
          <div class="col-xs-12">
            <a href="#" style="display: block; background: #0d1172; color: #fff; max-width: 240px; text-align: center; border-radius: 5px; padding: 10px 0; margin-top: 40px;" onclick="popupOpen();">Добавить участника</a>

            <h3>Участников сейчас: <?php echo $users_num;?></h3>

            <input type="text" name="user_search" id="user-search" class="form-input" placeholder="Поиск участника" style="max-width: 500px; margin-top: 40px;">

            <div class="users-items">
              <?php
                foreach ($result as $item){
              ?>
              <a href="profile.php?login=<?php echo $item['login'];?>" class="users-item rel">
                <div class="users-item__img">
                  <img src="img/uploads/<?php echo $item['photo'];?>" alt="">
                </div>
                <p class="lesson-review__name">
                  <?php echo $item['login'];?><br><?php echo $item['name'];?> <?php echo $item['surname'];?>
                </p>
                <p class="users-item__email" style="position: absolute; opacity: 0;"><?php echo $item['email'];?></p>
              </a>
              <?php
                };
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php else: ?>

    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Вам недоступна эта страница</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
          
          </div>
        </div>
      </div>
    </div>

    <?php endif; ?>

    <!-- СЕССИЯ ЕСТЬ -->

    <?php
      endif;
    ?>
    
      <div class="popup">
        <div class="popup-wrap">
          <div class="popup-cont">
            <p class="form-title">Данные участника:</p>
            <form action="functions/add_user.php" method="post">
              <p class="input-label">E-mail</p>
              <input type="email" name="user_mail" class="form-input" required>
              <p class="input-label">Статус</p>
              <select name="user_status" id="user-status">
                <option value="Игрок">Игрок</option>
                <option value="Партнер">Партнер</option>
                <option value="Капитан">Капитан</option>
              </select>
              <button class="form-btn" type="submit">Добавить</button>
            </form>

            <span class="popup-close" onclick="popupClose();">Закрыть</span>
          </div>
        </div>
      </div>

    <?php
      include 'footer.php';
    ?>

    <script>
      function popupOpen(){
        event.preventDefault();
        $('.popup').fadeIn(300);
      }

      function popupClose(){
        event.preventDefault();
        $('.popup').fadeOut(300);
      }

      $('#user-search').bind('input', function(){
        var search = $('#user-search').val();
        if(search != 0){
          $('.users-item').hide();
          $('.users-item').each(function(){
            var user_name = $(this).find('.lesson-review__name').text();
            var user_mail = $(this).find('.users-item__email').text();
            if((user_name.indexOf(search) !== -1)||(user_mail.indexOf(search) !== -1)){
              $(this).show();
            }
          })
        }
        else {
          $('.users-item').show();
        }
      });
    </script>
  </body>
</html>