# Пошаговое руководство по миграции проекта Phoenix

## 🎯 Цель миграции

Модернизировать старый PHP-проект для работы с PHP 8.x, устранить критические уязвимости безопасности и улучшить архитектуру кода.

---

## 📋 Предварительные требования

1. **PHP 8.0+** (рекомендуется 8.2+)
2. **Composer** для управления зависимостями
3. **Git** для контроля версий
4. **Резервная копия** текущей базы данных и файлов

---

## 🔄 Этап 1: Подготовка (1-2 часа)

### Шаг 1.1: Создание резервной копии

```bash
# Создать резервную копию БД
mysqldump -u username -p database_name > backup_$(date +%Y%m%d).sql

# Создать резервную копию файлов
tar -czf backup_files_$(date +%Y%m%d).tar.gz /path/to/project
```

### Шаг 1.2: Инициализация Composer

```bash
cd /path/to/phoenix_project
composer init
```

Создать `composer.json`:
```json
{
    "name": "phoenix/project",
    "description": "Phoenix Game Platform",
    "type": "project",
    "require": {
        "php": ">=8.0",
        "ext-pdo": "*",
        "ext-mbstring": "*"
    },
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    },
    "config": {
        "optimize-autoloader": true
    }
}
```

### Шаг 1.3: Создание структуры директорий

```bash
mkdir -p src/{Controllers,Models,Services,Middleware}
mkdir -p config
mkdir -p public
mkdir -p templates/{layouts,pages}
```

### Шаг 1.4: Создание файла конфигурации

Создать `config/database.php`:
```php
<?php
declare(strict_types=1);

return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'dbname' => getenv('DB_NAME') ?: 'phoenix_bd',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: '',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
```

Создать `.env.example`:
```
DB_HOST=localhost
DB_NAME=phoenix_bd
DB_USER=your_username
DB_PASS=your_password

APP_ENV=development
APP_DEBUG=true
```

Создать `.env` (не коммитить в git!):
```bash
cp .env.example .env
# Отредактировать .env с реальными данными
```

Добавить в `.gitignore`:
```
.env
vendor/
*.log
```

---

## 🔒 Этап 2: Критические исправления безопасности (4-6 часов)

### Шаг 2.1: Создание класса Database

Создать `src/Services/Database.php`:
```php
<?php
declare(strict_types=1);

namespace App\Services;

use PDO;
use PDOException;

class Database {
    private static ?PDO $instance = null;
    
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/database.php';
            
            $dsn = sprintf(
                "mysql:host=%s;dbname=%s;charset=%s",
                $config['host'],
                $config['dbname'],
                $config['charset']
            );
            
            try {
                self::$instance = new PDO(
                    $dsn,
                    $config['username'],
                    $config['password'],
                    $config['options']
                );
            } catch (PDOException $e) {
                error_log("Database connection failed: " . $e->getMessage());
                throw new \Exception("Не удалось подключиться к базе данных");
            }
        }
        
        return self::$instance;
    }
}
```

### Шаг 2.2: Миграция паролей в БД

**ВАЖНО:** Сначала создать скрипт для миграции существующих паролей.

Создать `migrate_passwords.php` (запустить один раз):
```php
<?php
require 'vendor/autoload.php';
require 'config/database.php';

use App\Services\Database;

$db = Database::getInstance();

// Получить всех пользователей
$stmt = $db->query("SELECT id, password FROM users WHERE password NOT LIKE '$2y%'");
$users = $stmt->fetchAll();

$updated = 0;
foreach ($users as $user) {
    // Хешируем существующий пароль
    // ВАЖНО: Это временное решение! В идеале пользователи должны сбросить пароли
    $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$hashed, $user['id']]);
    $updated++;
}

echo "Обновлено паролей: $updated\n";
```

### Шаг 2.3: Модернизация auth.php

Создать `src/Services/AuthService.php` (см. EXAMPLES_MODERNIZATION.php)

Создать `src/Controllers/AuthController.php` (см. EXAMPLES_MODERNIZATION.php)

Заменить `functions/auth.php`:
```php
<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\Database;
use App\Services\AuthService;
use App\Services\SessionService;
use App\Controllers\AuthController;

SessionService::start();
$db = Database::getInstance();
$authService = new AuthService($db);
$sessionService = new SessionService();
$controller = new AuthController($authService, $sessionService);

$controller->login();
```

### Шаг 2.4: Добавление CSRF защиты

Создать `src/Middleware/CsrfMiddleware.php`:
```php
<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Services\SessionService;

class CsrfMiddleware {
    public static function check(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            $sessionService = new SessionService();
            
            if (!$sessionService->validateCsrfToken($token)) {
                http_response_code(403);
                die('CSRF token validation failed');
            }
        }
    }
}
```

Добавить токен во все формы:
```php
<?php
$sessionService = new SessionService();
$token = $sessionService->generateCsrfToken();
?>
<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
```

---

## 🏗️ Этап 3: Рефакторинг (8-12 часов)

### Шаг 3.1: Создание базовых классов

#### User Model
Создать `src/Models/User.php`:
```php
<?php
declare(strict_types=1);

namespace App\Models;

class User {
    public int $id;
    public string $email;
    public string $login;
    public string $name;
    public string $surname;
    public string $male;
    public string $status;
    public int $active;
    public int $level;
    public float $experience;
    // ... остальные поля
    
    public static function fromArray(array $data): self {
        $user = new self();
        $user->id = (int)$data['id'];
        $user->email = $data['email'];
        // ... заполнить все поля
        return $user;
    }
    
    public function toArray(): array {
        return [
            'id' => $this->id,
            'email' => $this->email,
            // ... все поля
        ];
    }
}
```

#### UserStatsService
Создать `src/Services/UserStatsService.php` (см. EXAMPLES_MODERNIZATION.php)

### Шаг 3.2: Рефакторинг функций добавления статистики

Заменить все `functions/add_*.php` на использование `UserStatsService`:

**Было:**
```php
// functions/add_water.php
$user_login = $_POST['user_login'];
$water = $_POST['add_water'];
// ... прямой SQL
```

**Стало:**
```php
// functions/add_water.php
<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\Database;
use App\Services\UserStatsService;
use App\Services\SessionService;

SessionService::start();
$db = Database::getInstance();
$statsService = new UserStatsService($db);

try {
    $user_login = $_POST['user_login'] ?? '';
    $water = (float)($_POST['add_water'] ?? 0);
    $month = (int)($_POST['counter_month'] ?? date('n'));
    $day = (int)($_POST['counter_day'] ?? date('j'));
    
    $statsService->addWater($user_login, $water, $month, $day);
    
    // Обновить сессию
    $sessionService = new SessionService();
    $user = $statsService->getUser($user_login);
    $sessionService->setUser($user->toArray());
    
    header('Location: ../counter.php?day=' . $day . '&month=' . $month);
} catch (Exception $e) {
    error_log($e->getMessage());
    header('Location: ../counter.php?error=1');
}
```

### Шаг 3.3: Разделение логики и представления

Создать базовый контроллер `src/Controllers/BaseController.php`:
```php
<?php
declare(strict_types=1);

namespace App\Controllers;

abstract class BaseController {
    protected function render(string $template, array $data = []): void {
        extract($data);
        include __DIR__ . '/../../templates/pages/' . $template;
    }
    
    protected function redirect(string $url): void {
        header('Location: ' . $url);
        exit();
    }
    
    protected function json(array $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}
```

Вынести логику из `index.php` в контроллер:
```php
// src/Controllers/HomeController.php
class HomeController extends BaseController {
    public function index(): void {
        $sessionService = new SessionService();
        
        if (!$sessionService->isAuthenticated()) {
            $this->render('login.php');
            return;
        }
        
        $user = $sessionService->getUser();
        $this->render('dashboard.php', ['user' => $user]);
    }
}
```

---

## 🚀 Этап 4: Модернизация (4-6 часов)

### Шаг 4.1: Обновление синтаксиса PHP 8.x

Заменить `if-else` на `match` где уместно:
```php
// Было
if($status == 'Admin') {
    // ...
} elseif($status == 'Капитан') {
    // ...
} else {
    // ...
}

// Стало
match($status) {
    'Admin' => $this->showAdminMenu(),
    'Капитан' => $this->showCaptainMenu(),
    default => $this->showUserMenu()
};
```

### Шаг 4.2: Добавление типизации

Добавить `declare(strict_types=1);` в начало всех PHP файлов.

Добавить типы к функциям:
```php
// Было
function addWater($user_login, $water) { }

// Стало
function addWater(string $user_login, float $water): bool { }
```

### Шаг 4.3: Обработка ошибок

Создать `src/Exceptions/AppException.php`:
```php
<?php
declare(strict_types=1);

namespace App\Exceptions;

class AppException extends \Exception {}
class ValidationException extends AppException {}
class AuthenticationException extends AppException {}
class DatabaseException extends AppException {}
```

Добавить обработчик ошибок в `public/index.php`:
```php
set_error_handler(function($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new \ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function($exception) {
    error_log($exception->getMessage());
    if (getenv('APP_ENV') === 'development') {
        echo "<pre>" . $exception->getTraceAsString() . "</pre>";
    } else {
        echo "Произошла ошибка. Пожалуйста, попробуйте позже.";
    }
});
```

---

## 🧪 Этап 5: Тестирование (4-6 часов)

### Шаг 5.1: Создание тестовой среды

Создать `tests/` директорию и установить PHPUnit:
```bash
composer require --dev phpunit/phpunit
```

Создать `phpunit.xml`:
```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit>
    <testsuites>
        <testsuite name="Application Test Suite">
            <directory>tests</directory>
        </testsuite>
    </testsuites>
</phpunit>
```

### Шаг 5.2: Написание базовых тестов

Создать `tests/AuthServiceTest.php`:
```php
<?php
use PHPUnit\Framework\TestCase;
use App\Services\AuthService;

class AuthServiceTest extends TestCase {
    public function testAuthenticateWithValidCredentials() {
        // Тест успешной аутентификации
    }
    
    public function testAuthenticateWithInvalidCredentials() {
        // Тест неуспешной аутентификации
    }
}
```

### Шаг 5.3: Ручное тестирование

1. ✅ Проверить авторизацию
2. ✅ Проверить регистрацию
3. ✅ Проверить добавление статистики
4. ✅ Проверить редактирование профиля
5. ✅ Проверить загрузку файлов
6. ✅ Проверить работу для разных ролей

---

## 📝 Этап 6: Документация (2-3 часа)

### Шаг 6.1: Обновление README.md

Создать/обновить `README.md` с описанием:
- Требований к системе
- Инструкций по установке
- Структуры проекта
- API документации (если есть)

### Шаг 6.2: Добавление PHPDoc

Добавить документацию к классам и методам:
```php
/**
 * Сервис для работы со статистикой пользователей
 * 
 * @package App\Services
 */
class UserStatsService {
    /**
     * Добавить воду к статистике пользователя
     * 
     * @param string $user_login Логин пользователя
     * @param float $water Количество воды в литрах
     * @param int $month Месяц
     * @param int $day День
     * @return bool Успешность операции
     * @throws ValidationException Если данные невалидны
     * @throws DatabaseException Если ошибка БД
     */
    public function addWater(string $user_login, float $water, int $month, int $day): bool {
        // ...
    }
}
```

---

## ✅ Чеклист миграции

### Безопасность
- [ ] Все SQL-запросы используют prepared statements
- [ ] Пароли хешируются через password_hash()
- [ ] Добавлена CSRF защита
- [ ] Валидация всех входных данных
- [ ] Безопасная загрузка файлов
- [ ] Учетные данные вынесены в .env

### Архитектура
- [ ] Разделение на слои (MVC)
- [ ] Использование классов вместо процедурного кода
- [ ] Устранение дублирования кода
- [ ] Правильная работа с сессиями
- [ ] Обработка ошибок

### Модернизация
- [ ] PHP 8.x синтаксис
- [ ] Строгая типизация
- [ ] Пространства имен
- [ ] Автозагрузка через Composer
- [ ] Современная работа с БД (PDO)

### Тестирование
- [ ] Базовые unit-тесты
- [ ] Ручное тестирование функционала
- [ ] Тестирование безопасности

### Документация
- [ ] Обновлен README
- [ ] PHPDoc комментарии
- [ ] Инструкции по развертыванию

---

## 🚨 Важные замечания

1. **Постепенная миграция**: Не пытайтесь переписать всё сразу. Делайте по одному модулю.

2. **Тестирование**: После каждого этапа тестируйте функционал.

3. **Резервные копии**: Делайте бэкапы перед каждым крупным изменением.

4. **Пароли**: При миграции паролей пользователи должны будут сбросить пароли (или использовать временное решение).

5. **Совместимость**: Старый и новый код могут работать параллельно во время миграции.

---

## 📞 Поддержка

При возникновении проблем:
1. Проверьте логи ошибок (`error_log`)
2. Убедитесь, что все зависимости установлены (`composer install`)
3. Проверьте права доступа к файлам и директориям
4. Убедитесь, что PHP версия >= 8.0

---

**Удачи с миграцией! 🚀**
