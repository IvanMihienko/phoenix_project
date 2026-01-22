# 🚨 Быстрые исправления критических проблем

## ⚡ Что можно исправить прямо сейчас (без изменения архитектуры)

### 1. SQL Injection - Замена на prepared statements

**БЫЛО:**
```php
$result = $mysql->query("SELECT * FROM `users` WHERE `email` = '$user_mail'");
```

**СТАЛО:**
```php
$stmt = $mysql->prepare("SELECT * FROM `users` WHERE `email` = ?");
$stmt->bind_param("s", $user_mail);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
```

**Применить в файлах:**
- `functions/auth.php` (строки 7, 13, 19)
- `functions/registration.php` (строки 19, 22, 25)
- `functions/add_water.php` (строки 9, 24, 26, 29, 33, 40)
- Все файлы в `functions/add_*.php`
- `functions/edit_profile.php`
- `index.php` (строки 90, 94, 114, 136, 207)

---

### 2. Хеширование паролей

**БЫЛО:**
```php
// Регистрация
$mysql->query("INSERT INTO `users` ... `password`='$user_password'");

// Авторизация
$result = $mysql->query("SELECT * FROM `users` WHERE `email` = '$user_mail' AND `password` = '$user_password'");
```

**СТАЛО:**
```php
// Регистрация (functions/registration.php)
$hashed_password = password_hash($user_password, PASSWORD_DEFAULT);
$stmt = $mysql->prepare("UPDATE `users` SET ... `password`=? WHERE `email`=?");
$stmt->bind_param("ss", $hashed_password, $user_mail);
$stmt->execute();

// Авторизация (functions/auth.php)
$stmt = $mysql->prepare("SELECT * FROM `users` WHERE `email` = ?");
$stmt->bind_param("s", $user_mail);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($user_password, $user['password'])) {
    // Пароль верный
} else {
    header('Location: ../index.php?login_false=password');
    exit();
}
```

**ВАЖНО:** После этого пользователи не смогут войти со старыми паролями. Нужно либо:
- Попросить всех сбросить пароли
- Или создать скрипт миграции (см. MIGRATION_GUIDE.md)

---

### 3. Валидация входных данных

**Добавить в начало каждого файла обработки POST:**

```php
// Функция валидации
function validateInput($data, $type = 'string') {
    $data = trim($data);
    
    switch($type) {
        case 'email':
            return filter_var($data, FILTER_VALIDATE_EMAIL) ? $data : false;
        case 'int':
            return filter_var($data, FILTER_VALIDATE_INT);
        case 'float':
            return filter_var($data, FILTER_VALIDATE_FLOAT);
        case 'string':
        default:
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

// Использование
$user_mail = validateInput($_POST['user_mail'] ?? '', 'email');
if (!$user_mail) {
    header('Location: ../index.php?login_false=email');
    exit();
}

$user_password = $_POST['user_password'] ?? '';
if (empty($user_password)) {
    header('Location: ../index.php?login_false=password');
    exit();
}
```

---

### 4. Безопасная загрузка файлов

**В `functions/edit_profile.php`:**

**БЫЛО:**
```php
$user_photo = $_FILES['user_photo']['name'];
move_uploaded_file($_FILES['user_photo']['tmp_name'], '../img/uploads/' . $_FILES['user_photo']['name']);
```

**СТАЛО:**
```php
if ($_FILES['user_photo']['error'] !== UPLOAD_ERR_OK) {
    die('Ошибка загрузки файла');
}

// Проверка типа
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime_type = finfo_file($finfo, $_FILES['user_photo']['tmp_name']);
finfo_close($finfo);

if (!in_array($mime_type, $allowed_types)) {
    die('Недопустимый тип файла');
}

// Проверка размера (5MB)
if ($_FILES['user_photo']['size'] > 5 * 1024 * 1024) {
    die('Файл слишком большой');
}

// Безопасное имя файла
$extension = pathinfo($_FILES['user_photo']['name'], PATHINFO_EXTENSION);
$new_filename = uniqid() . '_' . time() . '.' . $extension;
$upload_path = '../img/uploads/' . $new_filename;

if (!move_uploaded_file($_FILES['user_photo']['tmp_name'], $upload_path)) {
    die('Не удалось сохранить файл');
}

// Обновить в БД
$stmt = $mysql->prepare("UPDATE `users` SET `photo`=? WHERE `login`=?");
$stmt->bind_param("ss", $new_filename, $user_login);
$stmt->execute();
```

---

### 5. Защита конфигурации

**Создать `.htaccess` в корне проекта:**

```apache
# Защита конфигов
<FilesMatch "^(\.env|config\.php|connect\.php)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Защита от просмотра директорий
Options -Indexes

# Защита от выполнения PHP в uploads
<Directory "img/uploads">
    php_flag engine off
</Directory>
```

**Переместить учетные данные:**

**БЫЛО (functions/connect.php):**
```php
$mysql = new mysqli('localhost', 'a0766296_phoenix_bd', 'cifiparuad', 'a0766296_phoenix_bd');
```

**СТАЛО:**
```php
// functions/connect.php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'phoenix_bd';

$mysql = new mysqli($host, $user, $pass, $dbname);
if ($mysql->connect_error) {
    die('Ошибка подключения: ' . $mysql->connect_error);
}
```

**Создать `.env` (не коммитить!):**
```
DB_HOST=localhost
DB_USER=a0766296_phoenix_bd
DB_PASS=cifiparuad
DB_NAME=a0766296_phoenix_bd
```

**Добавить в `.gitignore`:**
```
.env
```

---

### 6. Исправление работы с сессиями

**Создать `functions/session_init.php`:**

```php
<?php
if (session_status() === PHP_SESSION_NONE) {
    // Безопасные настройки
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    session_start();
}
```

**Включать в начале каждого файла вместо `session_start()`:**

```php
require_once 'functions/session_init.php';
```

**Исправить множественные вызовы session_start():**

**БЫЛО:**
```php
session_start();
unset($_SESSION['user']);
session_destroy();
session_start(); // ❌ Неправильно
```

**СТАЛО:**
```php
require_once 'functions/session_init.php';
unset($_SESSION['user']);
// Не нужно session_destroy() и повторный session_start()
// Просто обновить данные:
$result = $mysql->query("SELECT * FROM `users` WHERE `login` = ?");
// ... получить пользователя
$_SESSION['user'] = $user; // Просто обновить
```

---

### 7. Базовая CSRF защита

**Создать `functions/csrf.php`:**

```php
<?php
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) 
        && hash_equals($_SESSION['csrf_token'], $token);
}
```

**В формах добавить:**
```php
<?php
require_once 'functions/session_init.php';
require_once 'functions/csrf.php';
$token = generateCsrfToken();
?>
<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
```

**В обработчиках форм:**
```php
require_once 'functions/session_init.php';
require_once 'functions/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!validateCsrfToken($token)) {
        die('Ошибка безопасности. Обновите страницу и попробуйте снова.');
    }
}
```

---

### 8. Исправление проверки массивов

**БЫЛО:**
```php
if(count($user) == 0) { }
```

**СТАЛО:**
```php
if(empty($user)) { }
// или
if($user === false) { }
```

**Применить в:**
- `functions/auth.php` (строки 9, 15)
- `functions/registration.php` (строка 21)
- Все файлы `add_*.php`

---

### 9. Обработка ошибок БД

**Добавить проверку после каждого запроса:**

```php
$stmt = $mysql->prepare("SELECT * FROM `users` WHERE `email` = ?");
$stmt->bind_param("s", $user_mail);
$stmt->execute();

if ($stmt->error) {
    error_log("Database error: " . $stmt->error);
    die('Произошла ошибка. Пожалуйста, попробуйте позже.');
}

$result = $stmt->get_result();
```

---

### 10. Защита от XSS

**Экранировать все выводы:**

**БЫЛО:**
```php
<?php echo $_SESSION['user']['name']; ?>
<?php echo $error_text; ?>
```

**СТАЛО:**
```php
<?php echo htmlspecialchars($_SESSION['user']['name'], ENT_QUOTES, 'UTF-8'); ?>
<?php echo htmlspecialchars($error_text, ENT_QUOTES, 'UTF-8'); ?>
```

**Или создать функцию:**
```php
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
```

**Использовать:**
```php
<?php echo e($_SESSION['user']['name']); ?>
```

---

## 📝 Приоритет исправлений

1. **КРИТИЧНО (сделать немедленно):**
   - SQL Injection (п.1)
   - Хеширование паролей (п.2)
   - Валидация входных данных (п.3)

2. **ВАЖНО (сделать в ближайшее время):**
   - Безопасная загрузка файлов (п.4)
   - Защита конфигурации (п.5)
   - CSRF защита (п.7)

3. **РЕКОМЕНДУЕТСЯ:**
   - Исправление сессий (п.6)
   - Обработка ошибок (п.9)
   - Защита от XSS (п.10)

---

## ⚠️ Внимание!

После применения исправления паролей (п.2) пользователи не смогут войти со старыми паролями. Нужно либо:
1. Попросить всех сбросить пароли через форму восстановления
2. Создать скрипт миграции (см. MIGRATION_GUIDE.md)

---

## 🔍 Как проверить исправления

1. **SQL Injection:** Попробовать в форме входа: `' OR '1'='1`
2. **XSS:** Попробовать ввести: `<script>alert('XSS')</script>`
3. **CSRF:** Отправить форму без токена
4. **Валидация:** Отправить пустые или неверные данные

---

**Эти исправления можно применить БЕЗ изменения архитектуры проекта!**
