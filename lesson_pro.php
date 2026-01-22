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
            <h1>Феникс PRO</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <a href="lessonpro_edit.php?id=<?php echo $lesson['id'];?>" style="display: block; background: #0d1172; color: #fff; max-width: 240px; text-align: center; border-radius: 5px; padding: 10px 0; margin-top: 40px;">Редактировать задание</a>
            <div class="lesson-item">
              <div class="lesson-item__left" style="width: 100%;">
                <p class="lesson-item__title"><?php echo $lesson['name'];?></p>
              </div>
            </div>

            <div class="lesson-content">
              <?php echo nl2br($lesson['text']);?>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <div class="lesson-form">
              <p class="input-label">Ответить на задание:</p>
              <form action="functions/add_reviewpro.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="lesson_day" value="<?php echo $lesson['day'];?>">
                <input type="hidden" name="lesson_month" value="<?php echo $lesson['month'];?>">
                <input type="hidden" name="review_result" value="2">
                <input type="hidden" name="review_date" value="">
                <input type="hidden" name="lesson_id" value="<?php echo $lesson['id'];?>">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'];?>">
                <textarea name="lesson_comment" id="lesson-comment" cols="30" rows="6" class="form-input" required></textarea>
                <input type="file" name="lesson_file[]" multiple>
                <button class="form-btn review-pro" type="submit">Отправить</button>
              </form>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <?php
              $result = $mysql->query("SELECT * FROM `reviews` WHERE `lesson` = '$lesson_id' ORDER BY `id` DESC");              
              foreach ($result as $item){
                $user_login = $item['login'];
                $result2 = $mysql->query("SELECT * FROM `users` WHERE `login` = '$user_login'");
                $user = $result2->fetch_assoc();
            ?>
            <div class="lesson-review">
              <a href="profile.php?login=<?php echo $item['login'];?>" class="lesson-review__img" alt="">
                <img src="img/uploads/<?php echo $user['photo'];?>" alt="">
              </a>
              <div class="lesson-review__cont">
                <p class="lesson-review__name"><a href="profile.php?login=<?php echo $item['login'];?>"><?php echo $item['login'];?><br><?php echo $item['name'];?> <?php echo $item['surname'];?></a></p>
                <p class="lesson-review__text"><?php echo $item['text'];?></p>
                
                <?php
                  $review_id = $item['id'];
                  $result2 = $mysql->query("SELECT * FROM `reviews_images` WHERE `r_id` = '$review_id'");
                  $review_img = $result2->fetch_assoc();
                ?>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img1'];?>"><img src="img/uploads/<?php echo $review_img['img1'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img2'];?>"><img src="img/uploads/<?php echo $review_img['img2'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img3'];?>"><img src="img/uploads/<?php echo $review_img['img3'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img4'];?>"><img src="img/uploads/<?php echo $review_img['img4'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img5'];?>"><img src="img/uploads/<?php echo $review_img['img5'];?>" alt=""></a>

                <span class="lesson-review__date">Дата: <?php echo $item['date'];?> (По местному времени)</span>

                <span class="lesson-review__result" data-result="<?php echo $item['result'];?>"></span>

                <form action="functions/result_change.php" method="post" style="margin-top: 20px;">
                  <input type="hidden" name="lesson_id" value="<?php echo $item['lesson']?>">
                  <input type="hidden" name="review_id" value="<?php echo $item['id']?>">
                  <select name="result_change" id="result-change">
                    <option value="1">Принято</option>
                    <option value="0">Не принято</option>
                    <option value="2">Проверяется</option>
                  </select><br>
                  <button class="btn btn-primary" type="submit">Изменить</button>
                </form>
              </div>
            </div>
            <?php
              };
            ?>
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
            <h1>Феникс PRO</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <div class="lesson-item">
              <div class="lesson-item__left" style="width: 100%;">
                <p class="lesson-item__title"><?php echo $lesson['name'];?></p>
              </div>
            </div>

            <div class="lesson-content">
              <?php echo nl2br($lesson['text']);?>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <div class="lesson-form">
              <p class="input-label">Ответить на задание:</p>
              <form action="functions/add_reviewpro.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="lesson_day" value="<?php echo $lesson['day'];?>">
                <input type="hidden" name="lesson_month" value="<?php echo $lesson['month'];?>">
                <input type="hidden" name="review_result" value="2">
                <input type="hidden" name="review_date" value="">
                <input type="hidden" name="lesson_id" value="<?php echo $lesson['id'];?>">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'];?>">
                <textarea name="lesson_comment" id="lesson-comment" cols="30" rows="6" class="form-input" required></textarea>
                <input type="file" name="lesson_file[]" multiple>
                <button class="form-btn review-pro" type="submit">Отправить</button>
              </form>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <?php
              $user_telegram = $_SESSION['user']['telegram'];
              $result = $mysql->query("SELECT * FROM `reviews` WHERE `lesson` = '$lesson_id' ORDER BY `id` DESC");
              foreach ($result as $item){
                $user_login = $item['login'];
                $result2 = $mysql->query("SELECT * FROM `users` WHERE (`login`='$user_login') and (`captain`='$user_telegram')");
                $users = $result2->fetch_assoc();
                if($users['captain'] == $user_telegram):
            ?>
            <div class="lesson-review">
              <a href="profile.php?login=<?php echo $item['login'];?>" class="lesson-review__img" alt="">
                <img src="img/uploads/<?php echo $item['photo'];?>" alt="">
              </a>
              <div class="lesson-review__cont">
                <p class="lesson-review__name"><a href="profile.php?login=<?php echo $item['login'];?>"><?php echo $item['login'];?><br><?php echo $item['name'];?> <?php echo $item['surname'];?></a></p>
                <p class="lesson-review__text"><?php echo $item['text'];?></p>

                <?php
                  $review_id = $item['id'];
                  $result2 = $mysql->query("SELECT * FROM `reviews_images` WHERE `r_id` = '$review_id'");
                  $review_img = $result2->fetch_assoc();
                ?>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img1'];?>"><img src="img/uploads/<?php echo $review_img['img1'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img2'];?>"><img src="img/uploads/<?php echo $review_img['img2'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img3'];?>"><img src="img/uploads/<?php echo $review_img['img3'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img4'];?>"><img src="img/uploads/<?php echo $review_img['img4'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img5'];?>"><img src="img/uploads/<?php echo $review_img['img5'];?>" alt=""></a>

                <span class="lesson-review__date">Дата: <?php echo $item['date'];?> (По местному времени)</span>

                <span class="lesson-review__result" data-result="<?php echo $item['result'];?>"></span>

                <form action="functions/result_change.php" method="post" style="margin-top: 20px;">
                  <input type="hidden" name="lesson_id" value="<?php echo $item['lesson']?>">
                  <input type="hidden" name="review_id" value="<?php echo $item['id']?>">
                  <select name="result_change" id="result-change">
                    <option value="1">Принято</option>
                    <option value="0">Не принято</option>
                    <option value="2">Проверяется</option>
                  </select><br>
                  <button class="btn btn-primary" type="submit">Изменить</button>
                </form>
              </div>
            </div>
            <?php
              endif;
              };
            ?>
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
            <h1>Феникс PRO</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <div class="lesson-item">
              <div class="lesson-item__left" style="width: 100%;"></span>
                <p class="lesson-item__title"><?php echo $lesson['name'];?></p>
              </div>
            </div>

            <div class="lesson-content">
              <?php echo nl2br($lesson['text']);?>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <div class="lesson-form">
              <p class="input-label">Ответить на задание:</p>
              <form action="functions/add_reviewpro.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="lesson_day" value="<?php echo $lesson['day'];?>">
                <input type="hidden" name="lesson_month" value="<?php echo $lesson['month'];?>">
                <input type="hidden" name="review_result" value="2">
                <input type="hidden" name="review_date" value="">
                <input type="hidden" name="lesson_id" value="<?php echo $lesson['id'];?>">
                <input type="hidden" name="user_login" value="<?php echo $_SESSION['user']['login'];?>">
                <textarea name="lesson_comment" id="lesson-comment" cols="30" rows="6" class="form-input" required></textarea>
                <input type="file" name="lesson_file[]" multiple>
                <button class="form-btn review-pro" type="submit">Отправить</button>
              </form>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <h3>Мой отчет:</h3>
            <?php
              $user_login = $_SESSION['user']['login'];
              $result = $mysql->query("SELECT * FROM `reviews` WHERE `lesson` = '$lesson_id' and `login` = '$user_login' ORDER BY `id` DESC");
              foreach ($result as $item){
                $user_login = $item['login'];
                $result2 = $mysql->query("SELECT * FROM `users` WHERE `login` = '$user_login'");
                $user = $result2->fetch_assoc();
            ?>
            <div class="lesson-review">
              <a href="profile.php?login=<?php echo $item['login'];?>" class="lesson-review__img" alt="">
                <img src="img/uploads/<?php echo $user['photo'];?>" alt="">
              </a>
              <div class="lesson-review__cont">
                <p class="lesson-review__name"><a href="profile.php?login=<?php echo $item['login'];?>"><?php echo $item['login'];?><br><?php echo $item['name'];?> <?php echo $item['surname'];?></a></p>
                <p class="lesson-review__text"><?php echo $item['text'];?></p>

                <?php
                  $review_id = $item['id'];
                  $result2 = $mysql->query("SELECT * FROM `reviews_images` WHERE `r_id` = '$review_id'");
                  $review_img = $result2->fetch_assoc();
                ?>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img1'];?>"><img src="img/uploads/<?php echo $review_img['img1'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img2'];?>"><img src="img/uploads/<?php echo $review_img['img2'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img3'];?>"><img src="img/uploads/<?php echo $review_img['img3'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img4'];?>"><img src="img/uploads/<?php echo $review_img['img4'];?>" alt=""></a>
                <a class="review-img__link" data-fancybox="gallery" href="img/uploads/<?php echo $review_img['img5'];?>"><img src="img/uploads/<?php echo $review_img['img5'];?>" alt=""></a>

                <span class="lesson-review__date">Дата: <?php echo $item['date'];?> (По местному времени)</span>

                <span class="lesson-review__result" data-result="<?php echo $item['result'];?>"></span>
              </div>
            </div>
            <?php
              };
            ?>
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