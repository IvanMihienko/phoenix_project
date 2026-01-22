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
            <h1>Статистика выполнения</h1>
          </div>
        </div>

        <?php
          $lesson_day = $_GET['day'];
          $lesson_month = $_GET['month'];
          $male = $_GET['male'];

          require 'functions/connect.php';
          $result4 = $mysql->query("SELECT * FROM `lessons` WHERE (`male`='Мужской') and (`time`='6') ORDER BY `id`");

          if($male == ''){
            $result = $mysql->query("SELECT * FROM `users` WHERE (`login`!='') and (`active`='1') ORDER BY `name`");
          }
          else {
            $result = $mysql->query("SELECT * FROM `users` WHERE (`login`!='') and (`male`='$male') and (`active`='1') ORDER BY `name`");
            $result2 = $mysql->query("SELECT * FROM `lessons` WHERE (`day`='$lesson_day') and (`month`='$lesson_month') and (`male`='$male') and (`time`='6')");
            $result3 = $mysql->query("SELECT * FROM `lessons` WHERE (`day`='$lesson_day') and (`month`='$lesson_month') and (`male`='$male') and (`time`='18')");
            $lessons = $result2->fetch_assoc();
            $lessons3 = $result3->fetch_assoc();
            
            $lesson_id_utro = $lessons['id'];
            $lesson_id_vecher = $lessons3['id'];
          } 
        ?>

        <div class="row">
          <div class="col-xs-12">
            <div class="statistics-cont">
              <div class="sort-links">
                <a href="statistics.php?day=<?php echo $lesson_day;?>&month=<?php echo $lesson_month;?>&male=Мужской" class="btn btn-primary">Мужчины</a>
                <a href="statistics.php?day=<?php echo $lesson_day;?>&month=<?php echo $lesson_month;?>&male=Женский" class="btn btn-primary">Женщины</a>
              </div>
              <div class="statistics-header">
                <h3 class="sort-list__link rel" data-show="0" style="cursor: pointer;">
                  Задания <?php echo $lesson_day?>.<?php echo $lesson_month?>
                  <img src="img/sort-down.png" alt="" width="14px">
                  <ul class="sort-list">
                    <?php
                      $male2 = $_GET['male'];
                      foreach($result4 as $item){
                    ?>
                    <li><a href="statistics.php?day=<?php echo $item['day']?>&month=<?php echo $lesson_month;?>&male=<?php echo $male2?>">Задание <?php echo $item['day']?>.<?php echo $item['month']?></a></li>
                    <?php };?>
                  </ul>    
                </h3>
                <p>
                  <span>Утро</span>
                  <span>Вечер</span>
                </p>
              </div>
              <?php
                foreach ($result as $item){
                  $user_login = $item['login'];
                  $result_utro = $mysql->query("SELECT * FROM `reviews` WHERE (`lesson`='$lesson_id_utro') and (`login`='$user_login')");
                  $review = $result_utro->fetch_assoc();
                  $review_num = $result_utro->num_rows;
                  if($review_num == 0){
                    $review_result = 'Не сдал';
                  }
                  else {
                    $count = 0;
                    for($i=0; $i<$review_num; $i++){
                      if($review['result'][$i] == 1){
                        $count = $count + 1;
                      }
                    }
                    if ($count != 0){
                      $review_result = 'Сдал';
                    }
                    else {
                      $review_result = 'Не сдал';
                    }
                  }

                  $result_vecher = $mysql->query("SELECT * FROM `reviews` WHERE (`lesson`='$lesson_id_vecher') and (`login`='$user_login')");
                  $review2 = $result_vecher->fetch_assoc();
                  $review_num2 = $result_vecher->num_rows;
                  if($review_num2 == 0){
                    $review_result2 = 'Не сдал';
                  }
                  else {
                    $count2 = 0;
                    for($i=0; $i<$review_num2; $i++){
                      if($review2['result'][$i] == 1){
                        $count2 = $count2 + 1;
                      }
                    }
                    if ($count2 != 0){
                      $review_result2 = 'Сдал';
                    }
                    else {
                      $review_result2 = 'Не сдал';
                    }
                  }
              ?>
              <div class="statistics-items">
                <a href="profile.php?login=<?php echo $item['login'];?>" class="statistics-item">
                  <div class="statistics-item__img">
                    <img src="img/uploads/<?php echo $item['photo'];?>" alt="">
                  </div>
                  <p class="lesson-review__name">
                    <?php echo $item['name'];?><br><?php echo $item['surname'];?>
                  </p>
                </a>
                <div class="statistics-results">
                  <span><?php echo $review_result;?></span>
                  <span><?php echo $review_result2;?></span>
                </div>
              </div>
              <?php
                };
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php endif; ?>

    <?php if($_SESSION['user']['status'] == 'Капитан'): ?>

    <div class="section-main">
      <div class="container main-container">
        <div class="row">
          <div class="col-xs-12">
            <h1>Статистика выполнения</h1>
          </div>
        </div>

        <?php
          $user_telegram = $_SESSION['user']['telegram'];
          $lesson_day = $_GET['day'];
          $lesson_month = $_GET['month'];
          $male = $_GET['male'];

          require 'functions/connect.php';
          $result4 = $mysql->query("SELECT * FROM `lessons` WHERE (`male`='Мужской') and (`time`='6') ORDER BY `id`");

          if($male == ''){
            $result = $mysql->query("SELECT * FROM `users` WHERE (`login`!='') and (`captain`='$user_telegram') and (`active`='1') ORDER BY `id` DESC");
          }
          else {
            $result = $mysql->query("SELECT * FROM `users` WHERE (`login`!='') and (`captain`='$user_telegram') and (`male`='$male') and (`active`='1') ORDER BY `id` DESC");
            $result2 = $mysql->query("SELECT * FROM `lessons` WHERE (`day`='$lesson_day') and (`month`='$lesson_month') and (`male`='$male') and (`time`='6')");
            $result3 = $mysql->query("SELECT * FROM `lessons` WHERE (`day`='$lesson_day') and (`month`='$lesson_month') and (`male`='$male') and (`time`='18')");
            $lessons = $result2->fetch_assoc();
            $lessons3 = $result3->fetch_assoc();
            $lesson_id_utro = $lessons['id'];
            $lesson_id_vecher = $lessons3['id'];
          } 
        ?>

        <div class="row">
          <div class="col-xs-12">
            <div class="statistics-cont">
              <div class="sort-links">
                <a href="statistics.php?day=<?php echo $lesson_day;?>&month=<?php echo $lesson_month;?>&male=Мужской" class="btn btn-primary">Мужчины</a>
                <a href="statistics.php?day=<?php echo $lesson_day;?>&month=<?php echo $lesson_month;?>&male=Женский" class="btn btn-primary">Женщины</a>
              </div>
              <div class="statistics-header">
                <h3 class="sort-list__link rel" data-show="0" style="cursor: pointer;">
                  Задания <?php echo $lesson_day?>.<?php echo $lesson_month?>
                  <img src="img/sort-down.png" alt="" width="14px">
                  <ul class="sort-list">
                    <?php
                      foreach($result4 as $item){
                    ?>
                    <li><a href="statistics.php?day=<?php echo $item['day']?>&month=<?php echo $lesson_month;?>&male=<?php echo $male2?>">Задание <?php echo $item['day']?>.<?php echo $item['month']?></a></li>
                    <?php };?>
                  </ul>    
                </h3>
                <p>
                  <span>Утро</span>
                  <span>Вечер</span>
                </p>
              </div>
              <?php
                foreach ($result as $item){
                  $user_login = $item['login'];
                  $result_utro = $mysql->query("SELECT * FROM `reviews` WHERE (`lesson`='$lesson_id_utro') and (`login`='$user_login')");
                  $review = $result_utro->fetch_assoc();
                  $review_num = $result_utro->num_rows;
                  if($review_num == 0){
                    $review_result = 'Не сдал';
                  }
                  else {
                    $count = 0;
                    for($i=0; $i<$review_num; $i++){
                      if($review['result'][$i] == 1){
                        $count = $count + 1;
                      }
                    }
                    if ($count != 0){
                      $review_result = 'Сдал';
                    }
                    else {
                      $review_result = 'Не сдал';
                    }
                  }

                  $result_vecher = $mysql->query("SELECT * FROM `reviews` WHERE (`lesson`='$lesson_id_vecher') and (`login`='$user_login')");
                  $review2 = $result_vecher->fetch_assoc();
                  $review_num2 = $result_vecher->num_rows;
                  if($review_num2 == 0){
                    $review_result2 = 'Не сдал';
                  }
                  else {
                    $count2 = 0;
                    for($i=0; $i<$review_num2; $i++){
                      if($review2['result'][$i] == 1){
                        $count2 = $count2 + 1;
                      }
                    }
                    if ($count2 != 0){
                      $review_result2 = 'Сдал';
                    }
                    else {
                      $review_result2 = 'Не сдал';
                    }
                  }
              ?>
              <div class="statistics-items">
                <a href="profile.php?login=<?php echo $item['login'];?>" class="statistics-item">
                  <div class="statistics-item__img">
                    <img src="img/uploads/<?php echo $item['photo'];?>" alt="">
                  </div>
                  <p class="lesson-review__name">
                    <?php echo $item['name'];?><br><?php echo $item['surname'];?>
                  </p>
                </a>
                <div class="statistics-results">
                  <span><?php echo $review_result;?></span>
                  <span><?php echo $review_result2;?></span>
                </div>
              </div>
              <?php
                };
              ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php endif; ?>

    <?php if(($_SESSION['user']['status'] != 'Капитан')and($_SESSION['user']['status'] != 'Admin')): ?>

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
    

    <?php
      include 'footer.php';
    ?>

    <script>
      function statisticsResult(){
        $('.statistics-items').each(function(){
          $(this).find('.statistics-results span').each(function(){
            if($(this).text() == 'Сдал'){
              $(this).css('background', 'green');
            }
            else {
              $(this).css('background', 'red');
            }
          })
        })
      }

      statisticsResult();
    </script>
  </body>
</html>