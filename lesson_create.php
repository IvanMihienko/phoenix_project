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
              <form action="functions/add_lesson.php" method="post">
                <p class="input-label">Для кого</p>
                <select name="lesson_male" id="lesson-male">
                  <option value="Мужской">Муж</option>
                  <option value="Женский">Жен</option>
                </select>
                <p class="input-label">Название</p>
                <input type="text" name="lesson_name" class="form-input" required>
                <div class="input-label">Дата задания (день и месяц)</div>
                <select name="lesson_day" id="lesson-day">
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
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
                  <option value="16">16</option>
                  <option value="17">17</option>
                  <option value="18">18</option>
                  <option value="19">19</option>
                  <option value="20">20</option>
                  <option value="21">21</option>
                  <option value="22">22</option>
                  <option value="23">23</option>
                  <option value="24">24</option>
                  <option value="25">25</option>
                  <option value="26">26</option>
                  <option value="27">27</option>
                  <option value="28">28</option>
                  <option value="29">29</option>
                  <option value="30">30</option>
                  <option value="31">31</option>
                </select>
                <select name="lesson_month" id="lesson-month">
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
                  <option value="6">6</option>
                  <option value="7">7</option>
                  <option value="8">8</option>
                  <option value="9">9</option>
                  <option value="10">10</option>
                  <option value="11">11</option>
                  <option value="12">12</option>
                </select>
                <p class="input-label">Время</p>
                <select name="lesson_time" id="lesson_time">
                  <option value="6">Утро</option>
                  <option value="18">Вечер</option>
                </select>
                <p class="input-label">Описание</p>
                <span class="btn btn-primary">Ссылка</span>
                <textarea name="lesson_desc" id="lesson-desc" cols="30" rows="16" class="form-input" required></textarea>

                <button class="form-btn">Создать</button>
              </form>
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