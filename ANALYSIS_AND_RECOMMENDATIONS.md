# Анализ кода проекта Phoenix и рекомендации по модернизации

## 📋 Обзор проекта

Проект представляет собой игровую платформу на PHP с системой:
- Аутентификации пользователей
- Системы достижений и статистики (вода, упражнения, медитации, книги и т.д.)
- Рейтинга и уровней
- Ролей пользователей (Admin, Капитан, обычные пользователи)
- Управления уроками и заданиями

---

## 🚨 Критические проблемы безопасности

### 1. SQL Injection (КРИТИЧНО!)
**Проблема:** Все SQL-запросы используют прямую интерполяцию строк без подготовленных запросов.

**Примеры:**
```php
// functions/auth.php
$result = $mysql->query("SELECT * FROM `users` WHERE `email` = '$user_mail'");
$result = $mysql->query("SELECT * FROM `users` WHERE `email` = '$user_mail' AND `password` = '$user_password'");
```

**Решение:** Использовать подготовленные запросы (prepared statements):
```php
$stmt = $mysql->prepare("SELECT * FROM `users` WHERE `email` = ?");
$stmt->bind_param("s", $user_mail);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
```

### 2. Хранение паролей в открытом виде (КРИТИЧНО!)
**Проблема:** Пароли хранятся в базе данных в открытом виде.

**Текущий код:**
```php
$result = $mysql->query("SELECT * FROM `users` WHERE `email` = '$user_mail' AND `password` = '$user_password'");
```

**Решение:** Использовать `password_hash()` и `password_verify()`:
```php
// При регистрации
$hashed_password = password_hash($user_password, PASSWORD_DEFAULT);

// При авторизации
if (password_verify($user_password, $user['password'])) {
    // Пароль верный
}
```

### 3. Отсутствие валидации входных данных
**Проблема:** Данные из `$_POST` используются напрямую без проверки.

**Решение:** Добавить валидацию и санитизацию:
```php
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function sanitizeString($string) {
    return htmlspecialchars(strip_tags(trim($string)), ENT_QUOTES, 'UTF-8');
}
```

### 4. Небезопасная загрузка файлов
**Проблема:** В `edit_profile.php` файлы загружаются без проверки типа и размера.

**Текущий код:**
```php
move_uploaded_file($_FILES['user_photo']['tmp_name'], '../img/uploads/' . $_FILES['user_photo']['name']);
```

**Решение:**
```php
$allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
$max_size = 5 * 1024 * 1024; // 5MB

if (!in_array($_FILES['user_photo']['type'], $allowed_types)) {
    die('Недопустимый тип файла');
}

if ($_FILES['user_photo']['size'] > $max_size) {
    die('Файл слишком большой');
}

$extension = pathinfo($_FILES['user_photo']['name'], PATHINFO_EXTENSION);
$new_filename = uniqid() . '.' . $extension;
move_uploaded_file($_FILES['user_photo']['tmp_name'], '../img/uploads/' . $new_filename);
```

### 5. Отсутствие CSRF защиты
**Проблема:** Нет защиты от CSRF-атак.

**Решение:** Использовать токены CSRF:
```php
// Генерация токена
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// В форме
<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

// Проверка
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die('CSRF token mismatch');
}
```

### 6. Хардкод учетных данных
**Проблема:** Учетные данные БД и email в коде.

**Решение:** Использовать переменные окружения:
```php
// .env файл (не коммитить в git!)
DB_HOST=localhost
DB_USER=username
DB_PASS=password
DB_NAME=database

// config.php
$db_config = [
    'host' => getenv('DB_HOST'),
    'user' => getenv('DB_USER'),
    'pass' => getenv('DB_PASS'),
    'name' => getenv('DB_NAME')
];
```

---

## ⚠️ Проблемы архитектуры и кода

### 7. Смешение логики и представления
**Проблема:** PHP-код смешан с HTML, бизнес-логика в представлении.

**Пример:**
```php
// index.php - сложная логика расчета сердец прямо в шаблоне
$result = $mysql->query("SELECT * FROM `lessons` WHERE (`male`='$male') and (`time`='18')");
foreach($result as $item){
    // ... сложная логика
}
```

**Решение:** Разделить на слои:
- **Модели** - работа с данными
- **Контроллеры** - обработка запросов
- **Представления** - только отображение

### 8. Дублирование кода
**Проблема:** Одинаковая логика повторяется в разных файлах (например, `add_water.php`, `add_book.php`).

**Решение:** Создать общие функции/классы:
```php
class UserStatsService {
    public function addStat($user_login, $stat_type, $value, $month, $day) {
        // Общая логика для всех типов статистики
    }
}
```

### 9. Неправильная работа с сессиями
**Проблема:** Множественные вызовы `session_start()`, уничтожение и пересоздание сессии.

**Текущий код:**
```php
session_start();
unset($_SESSION['user']);
session_destroy();
session_start(); // Создание новой сессии
```

**Решение:** Единая точка инициализации сессии:
```php
// bootstrap.php или config.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
```

### 10. Отсутствие обработки ошибок
**Проблема:** Нет обработки ошибок БД и других исключений.

**Решение:**
```php
try {
    $result = $mysql->query($sql);
    if (!$result) {
        throw new Exception($mysql->error);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    // Показать пользователю понятное сообщение
}
```

### 11. Устаревшие практики PHP
**Проблемы:**
- Использование `count()` для проверки массива
- Отсутствие типизации
- Нет пространств имен
- Устаревшие функции

**Решение:**
```php
// Вместо count($user) == 0
if (empty($user)) { }

// Добавить типизацию
function addWater(string $user_login, float $water): bool { }

// Использовать namespaces
namespace App\Services;
```

---

## 🔄 Рекомендации по модернизации для PHP 8.x

### 1. Обновить синтаксис
```php
// PHP 8.0+ - Named arguments, match expression, attributes
match($status) {
    'Admin' => $this->showAdminMenu(),
    'Капитан' => $this->showCaptainMenu(),
    default => $this->showUserMenu()
};
```

### 2. Использовать строгую типизацию
```php
declare(strict_types=1);

class UserService {
    public function authenticate(string $email, string $password): ?User {
        // ...
    }
}
```

### 3. Современная работа с БД - PDO
```php
class Database {
    private PDO $pdo;
    
    public function __construct() {
        $this->pdo = new PDO(
            "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }
    
    public function query(string $sql, array $params = []): array {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
```

### 4. Использовать автозагрузку классов (PSR-4)
```php
// composer.json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}

// src/Services/UserService.php
namespace App\Services;

class UserService {
    // ...
}
```

### 5. Добавить валидацию через библиотеки
```php
// Использовать библиотеку, например, Respect/Validation
use Respect\Validation\Validator as v;

$emailValidator = v::email()->notEmpty();
if (!$emailValidator->validate($user_mail)) {
    throw new ValidationException('Invalid email');
}
```

---

## 📦 Предлагаемая структура проекта

```
phoenix_project/
├── config/
│   ├── database.php
│   ├── app.php
│   └── .env.example
├── src/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── UserController.php
│   │   └── StatsController.php
│   ├── Models/
│   │   ├── User.php
│   │   └── Lesson.php
│   ├── Services/
│   │   ├── AuthService.php
│   │   ├── UserStatsService.php
│   │   └── EmailService.php
│   └── Middleware/
│       ├── AuthMiddleware.php
│       └── CsrfMiddleware.php
├── public/
│   ├── index.php (точка входа)
│   ├── css/
│   ├── js/
│   └── img/
├── templates/
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   └── pages/
│       ├── login.php
│       └── dashboard.php
├── vendor/ (Composer зависимости)
├── composer.json
└── .htaccess
```

---

## 🛠️ План миграции (поэтапно)

### Этап 1: Критическая безопасность (приоритет 1)
1. ✅ Заменить все SQL-запросы на prepared statements
2. ✅ Внедрить хеширование паролей
3. ✅ Добавить валидацию входных данных
4. ✅ Исправить загрузку файлов
5. ✅ Добавить CSRF защиту

### Этап 2: Рефакторинг (приоритет 2)
1. ✅ Вынести конфигурацию в отдельные файлы
2. ✅ Создать классы для работы с БД
3. ✅ Разделить логику и представление
4. ✅ Устранить дублирование кода

### Этап 3: Модернизация (приоритет 3)
1. ✅ Обновить до PHP 8.x синтаксиса
2. ✅ Внедрить автозагрузку классов
3. ✅ Добавить обработку ошибок
4. ✅ Внедрить логирование

### Этап 4: Улучшения (приоритет 4)
1. ✅ Добавить тесты
2. ✅ Оптимизировать запросы к БД
3. ✅ Добавить кэширование
4. ✅ Улучшить UX

---

## 📝 Конкретные примеры исправлений

### Пример 1: Безопасная аутентификация

**Было:**
```php
// functions/auth.php
$user_mail = $_POST['user_mail'];
$user_password = $_POST['user_password'];
$result = $mysql->query("SELECT * FROM `users` WHERE `email` = '$user_mail' AND `password` = '$user_password'");
```

**Стало:**
```php
// src/Services/AuthService.php
namespace App\Services;

class AuthService {
    private PDO $db;
    
    public function authenticate(string $email, string $password): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return null;
    }
}
```

### Пример 2: Безопасное добавление статистики

**Было:**
```php
// functions/add_water.php
$user_login = $_POST['user_login'];
$water = $_POST['add_water'];
$mysql->query("UPDATE `users` SET `water`='$user_water' WHERE `login`='$user_login'");
```

**Стало:**
```php
// src/Services/UserStatsService.php
public function addWater(string $user_login, float $water): bool {
    $this->db->beginTransaction();
    
    try {
        $stmt = $this->db->prepare("UPDATE users SET water = water + ? WHERE login = ?");
        $stmt->execute([$water, $user_login]);
        
        $this->updateExperience($user_login, $water * 10);
        $this->updateDailyCounter($user_login, 'water', $water);
        
        $this->db->commit();
        return true;
    } catch (Exception $e) {
        $this->db->rollBack();
        error_log($e->getMessage());
        return false;
    }
}
```

---

## 🔍 Дополнительные рекомендации

1. **Версионирование API** - если планируется API
2. **Логирование** - использовать Monolog
3. **Кэширование** - Redis/Memcached для часто запрашиваемых данных
4. **Тестирование** - PHPUnit для unit-тестов
5. **CI/CD** - автоматизация развертывания
6. **Документация** - PHPDoc для всех методов
7. **Code style** - PSR-12 стандарт кодирования

---

## ⚡ Быстрые исправления (можно сделать сразу)

1. Добавить `.htaccess` для защиты конфигов:
```apache
<FilesMatch "^(config|\.env)">
    Order allow,deny
    Deny from all
</FilesMatch>
```

2. Добавить error reporting в development:
```php
if (getenv('APP_ENV') === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
```

3. Добавить базовую валидацию:
```php
function validateInput($data, $type) {
    switch($type) {
        case 'email':
            return filter_var($data, FILTER_VALIDATE_EMAIL);
        case 'int':
            return filter_var($data, FILTER_VALIDATE_INT);
        case 'float':
            return filter_var($data, FILTER_VALIDATE_FLOAT);
        default:
            return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}
```

---

## 📚 Полезные ресурсы

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP The Right Way](https://phptherightway.com/)
- [PSR Standards](https://www.php-fig.org/psr/)
- [PHP 8.0 Migration Guide](https://www.php.net/manual/en/migration80.php)

---

**Важно:** Начните с исправления критических проблем безопасности (SQL Injection, пароли), затем переходите к рефакторингу и модернизации.
