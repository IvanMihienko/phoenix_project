<!DOCTYPE html>
<html lang="ru">
  <head>
    <?php
      include 'header.php';
    ?>

    <script src="ckeditor/ckeditor.js"></script>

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
            <h1>Создать задание</h1>
          </div>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <div class="lesson-create__form">
              <form action="functions/add_lessonpro.php" method="post">

                <p class="input-label">Название</p>
                <input type="text" name="lesson_name" class="form-input" required>

                <p class="input-label">Описание</p>
                <!--<span class="btn btn-primary" onclick="$('.popup-link').fadeIn();">Ссылка</span>-->
                <textarea name="lesson_desc" id="lesson-desc" cols="30" rows="16" class="form-input" required></textarea>

                <button class="form-btn">Создать</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="popup popup-link">
      <div class="popup-wrap">
        <div class="popup-cont">
          <p class="form-title">Вставьте ссылку:</p>
          <input type="text" name="lesson_link" class="form-input">
          <button class="btn btn-primary btn-link">Добавить</button>
          <button class="btn btn-secondary" onclick="popupClose();">Закрыть</button>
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

      function popupClose(){
        event.preventDefault();
        $('.popup').fadeOut(300);
      }

      function insertText( id, text ) {
        //ищем элемент по id
        var txtarea = document.getElementById(id);
        //ищем первое положение выделенного символа
        var start = txtarea.selectionStart;
        //ищем последнее положение выделенного символа
        var end = txtarea.selectionEnd;
        // текст до + вставка + текст после (если этот код не работает, значит у вас несколько id)
        var finText = txtarea.value.substring(0, start) + text + txtarea.value.substring(end);
        // подмена значения
        txtarea.value = finText;
        // возвращаем фокус на элемент
        txtarea.focus();
        // возвращаем курсор на место - учитываем выделили ли текст или просто курсор поставили
        txtarea.selectionEnd = ( start == end )? (end + text.length) : end ;
      }
      $('.btn-link').click(function(){
        insertText('lesson-desc', $("name=['lesson_link']").val());
      })
    </script>
  </body>
</html>