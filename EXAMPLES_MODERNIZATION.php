<?php
/**
 * ПРИМЕРЫ МОДЕРНИЗАЦИИ КОДА
 * 
 * Этот файл содержит примеры того, как можно модернизировать
 * существующий код для соответствия современным стандартам PHP 8.x
 */

declare(strict_types=1);

// ============================================================================
// ПРИМЕР 1: Модернизированная аутентификация
// ============================================================================

/**
 * БЫЛО (functions/auth.php):
 * 
 * $user_mail = $_POST['user_mail'];
 * $user_password = $_POST['user_password'];
 * $result = $mysql->query("SELECT * FROM `users` WHERE `email` = '$user_mail'");
 * $user = $result->fetch_assoc();
 * if(count($user) == 0){
 *     header('Location: ../index.php?login_false=email');
 *     exit();
 * }
 */

/**
 * СТАЛО: Безопасная аутентификация с подготовленными запросами
 */
class AuthService {
    private PDO $db;
    
    public function __construct(PDO $db) {
        $this->db = $db;
    }
    
    /**
     * Аутентификация пользователя
     * 
     * @param string $email Email пользователя
     * @param string $password Пароль (в открытом виде)
     * @return array|null Данные пользователя или null при ошибке
     * @throws AuthenticationException
     */
    public function authenticate(string $email, string $password): ?array {
        // Валидация email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new AuthenticationException('Неверный формат email');
        }
        
        // Поиск пользователя с подготовленным запросом
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE email = ? AND active = 1 LIMIT 1"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            throw new AuthenticationException('Пользователь не найден или неактивен');
        }
        
        // Проверка пароля (хешированного)
        if (!password_verify($password, $user['password'])) {
            throw new AuthenticationException('Неверный пароль');
        }
        
        // Удаляем пароль из результата (безопасность)
        unset($user['password']);
        
        return $user;
    }
}

class AuthenticationException extends Exception {}

// ============================================================================
// ПРИМЕР 2: Модернизированное добавление статистики
// ============================================================================

/**
 * БЫЛО (functions/add_water.php):
 * 
 * $user_login = $_POST['user_login'];
 * $water = $_POST['add_water'];
 * $mysql->query("UPDATE `users` SET `water`='$user_water' WHERE `login`='$user_login'");
 */

/**
 * СТАЛО: Безопасное добавление статистики с транзакциями
 */
class UserStatsService {
    private PDO $db;
    
    public function __construct(PDO $db) {
        $this->db = $db;
    }
    
    /**
     * Добавить воду к статистике пользователя
     * 
     * @param string $user_login Логин пользователя
     * @param float $water Количество воды в литрах
     * @param int $month Месяц
     * @param int $day День
     * @return bool Успешность операции
     */
    public function addWater(string $user_login, float $water, int $month, int $day): bool {
        // Валидация входных данных
        if ($water <= 0 || $water > 100) {
            throw new InvalidArgumentException('Недопустимое количество воды');
        }
        
        $this->db->beginTransaction();
        
        try {
            // Получаем текущие данные пользователя
            $stmt = $this->db->prepare("SELECT * FROM users WHERE login = ? FOR UPDATE");
            $stmt->execute([$user_login]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                throw new Exception('Пользователь не найден');
            }
            
            // Рассчитываем новые значения
            $new_water = $user['water'] + $water;
            $water_exp = $water * 10;
            $new_exp = $user['experience'] + $water_exp;
            $water_mana = $water / 10;
            $new_mana = $user['mana'] + $water_mana;
            
            // Проверяем повышение уровня
            $user_level = $user['level'];
            $exp_next = 100 * pow(1.8, $user_level);
            if ($new_exp >= $exp_next) {
                $user_level++;
            }
            
            // Обновляем пользователя
            $stmt = $this->db->prepare(
                "UPDATE users SET 
                    level = ?, 
                    water = ?, 
                    experience = ?, 
                    mana = ? 
                WHERE login = ?"
            );
            $stmt->execute([$user_level, $new_water, $new_exp, $new_mana, $user_login]);
            
            // Обновляем дневной счетчик
            $this->updateDailyCounter($user_login, 'water', $water, $month, $day);
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Error adding water: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Обновить дневной счетчик
     */
    private function updateDailyCounter(
        string $user_login, 
        string $stat_type, 
        float $value, 
        int $month, 
        int $day
    ): void {
        // Проверяем существование записи
        $stmt = $this->db->prepare(
            "SELECT * FROM counter_review 
             WHERE login = ? AND month = ? AND day = ?"
        );
        $stmt->execute([$user_login, $month, $day]);
        $counter = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($counter) {
            // Обновляем существующую запись
            $new_value = $counter[$stat_type] + $value;
            $stmt = $this->db->prepare(
                "UPDATE counter_review 
                 SET {$stat_type} = ? 
                 WHERE login = ? AND month = ? AND day = ?"
            );
            $stmt->execute([$new_value, $user_login, $month, $day]);
        } else {
            // Создаем новую запись
            $stmt = $this->db->prepare(
                "INSERT INTO counter_review (login, month, day, {$stat_type}) 
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$user_login, $month, $day, $value]);
        }
    }
}

// ============================================================================
// ПРИМЕР 3: Модернизированная работа с БД
// ============================================================================

/**
 * БЫЛО (functions/connect.php):
 * 
 * $mysql = new mysqli('localhost', 'user', 'pass', 'db');
 */

/**
 * СТАЛО: Класс для работы с БД с использованием PDO
 */
class Database {
    private static ?PDO $instance = null;
    
    /**
     * Получить экземпляр подключения к БД (Singleton)
     */
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $host = getenv('DB_HOST') ?: 'localhost';
            $dbname = getenv('DB_NAME') ?: 'phoenix_bd';
            $user = getenv('DB_USER') ?: 'user';
            $pass = getenv('DB_PASS') ?: 'password';
            
            $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false, // Безопасность
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ];
            
            try {
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                error_log("Database connection failed: " . $e->getMessage());
                throw new Exception("Не удалось подключиться к базе данных");
            }
        }
        
        return self::$instance;
    }
    
    /**
     * Запрещаем клонирование
     */
    private function __clone() {}
    
    /**
     * Запрещаем десериализацию
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

// ============================================================================
// ПРИМЕР 4: Модернизированная регистрация
// ============================================================================

/**
 * БЫЛО (functions/registration.php):
 * 
 * $user_mail = $_POST['user_mail'];
 * $user_password = $_POST['user_password'];
 * $result = $mysql->query("SELECT * FROM `users` WHERE `email` = '$user_mail'");
 */

/**
 * СТАЛО: Безопасная регистрация с валидацией
 */
class RegistrationService {
    private PDO $db;
    
    public function __construct(PDO $db) {
        $this->db = $db;
    }
    
    /**
     * Зарегистрировать нового пользователя
     */
    public function register(array $data): array {
        // Валидация данных
        $errors = $this->validateRegistrationData($data);
        if (!empty($errors)) {
            throw new ValidationException('Ошибки валидации', $errors);
        }
        
        // Проверка существования email
        if ($this->emailExists($data['email'])) {
            throw new ValidationException('Email уже зарегистрирован');
        }
        
        // Проверка существования login
        if ($this->loginExists($data['login'])) {
            throw new ValidationException('Логин уже занят');
        }
        
        // Хеширование пароля
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Обработка telegram (удаление @ если есть)
        $telegram = ltrim($data['telegram'], '@');
        
        // Вставка в БД
        $stmt = $this->db->prepare(
            "INSERT INTO users (
                email, name, surname, login, male, phone, 
                telegram, captain, password, active, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())"
        );
        
        $stmt->execute([
            $data['email'],
            $data['name'],
            $data['surname'],
            $data['login'],
            $data['male'],
            $data['phone'],
            $telegram,
            $data['captain'],
            $hashed_password
        ]);
        
        // Отправка email (можно вынести в отдельный сервис)
        $this->sendRegistrationEmail($data['email'], $data['password']);
        
        return ['success' => true, 'message' => 'Регистрация успешна'];
    }
    
    /**
     * Валидация данных регистрации
     */
    private function validateRegistrationData(array $data): array {
        $errors = [];
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Неверный формат email';
        }
        
        if (empty($data['password']) || strlen($data['password']) < 6) {
            $errors['password'] = 'Пароль должен быть не менее 6 символов';
        }
        
        if (empty($data['name']) || strlen($data['name']) < 2) {
            $errors['name'] = 'Имя должно быть не менее 2 символов';
        }
        
        if (empty($data['login']) || strlen($data['login']) < 3) {
            $errors['login'] = 'Логин должен быть не менее 3 символов';
        }
        
        return $errors;
    }
    
    private function emailExists(string $email): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }
    
    private function loginExists(string $login): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE login = ?");
        $stmt->execute([$login]);
        return $stmt->fetchColumn() > 0;
    }
    
    private function sendRegistrationEmail(string $email, string $password): void {
        // Использовать современную библиотеку для отправки email
        // Например, PHPMailer или Symfony Mailer
    }
}

class ValidationException extends Exception {
    private array $errors;
    
    public function __construct(string $message, array $errors = []) {
        parent::__construct($message);
        $this->errors = $errors;
    }
    
    public function getErrors(): array {
        return $this->errors;
    }
}

// ============================================================================
// ПРИМЕР 5: Безопасная загрузка файлов
// ============================================================================

/**
 * БЫЛО (functions/edit_profile.php):
 * 
 * $user_photo = $_FILES['user_photo']['name'];
 * move_uploaded_file($_FILES['user_photo']['tmp_name'], '../img/uploads/' . $_FILES['user_photo']['name']);
 */

/**
 * СТАЛО: Безопасная загрузка файлов с валидацией
 */
class FileUploadService {
    private const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private const MAX_SIZE = 5 * 1024 * 1024; // 5MB
    private const UPLOAD_DIR = '../img/uploads/';
    
    /**
     * Загрузить фото пользователя
     */
    public function uploadUserPhoto(array $file, string $user_login): string {
        // Проверка наличия файла
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new Exception('Файл не был загружен');
        }
        
        // Проверка размера
        if ($file['size'] > self::MAX_SIZE) {
            throw new Exception('Файл слишком большой (максимум 5MB)');
        }
        
        // Проверка типа файла
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mime_type, self::ALLOWED_TYPES)) {
            throw new Exception('Недопустимый тип файла');
        }
        
        // Генерация безопасного имени файла
        $extension = $this->getExtensionFromMime($mime_type);
        $filename = $this->generateSafeFilename($user_login, $extension);
        $filepath = self::UPLOAD_DIR . $filename;
        
        // Перемещение файла
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new Exception('Не удалось сохранить файл');
        }
        
        // Установка прав доступа
        chmod($filepath, 0644);
        
        return $filename;
    }
    
    /**
     * Удалить старое фото
     */
    public function deleteOldPhoto(string $filename): void {
        $filepath = self::UPLOAD_DIR . $filename;
        if (file_exists($filepath)) {
            unlink($filepath);
        }
    }
    
    private function getExtensionFromMime(string $mime_type): string {
        $mime_to_ext = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];
        
        return $mime_to_ext[$mime_type] ?? 'jpg';
    }
    
    private function generateSafeFilename(string $user_login, string $extension): string {
        $safe_login = preg_replace('/[^a-zA-Z0-9_-]/', '', $user_login);
        $timestamp = time();
        $random = bin2hex(random_bytes(4));
        
        return "{$safe_login}_{$timestamp}_{$random}.{$extension}";
    }
}

// ============================================================================
// ПРИМЕР 6: Контроллер для обработки запросов
// ============================================================================

/**
 * СТАЛО: Контроллер вместо смешения логики и представления
 */
class AuthController {
    private AuthService $authService;
    private SessionService $sessionService;
    
    public function __construct(
        AuthService $authService,
        SessionService $sessionService
    ) {
        $this->authService = $authService;
        $this->sessionService = $sessionService;
    }
    
    /**
     * Обработка POST запроса на авторизацию
     */
    public function login(): void {
        // Проверка CSRF токена
        if (!$this->sessionService->validateCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->redirectWithError('index.php', 'csrf_error');
            return;
        }
        
        try {
            $email = $_POST['user_mail'] ?? '';
            $password = $_POST['user_password'] ?? '';
            
            $user = $this->authService->authenticate($email, $password);
            
            // Сохранение в сессию
            $this->sessionService->setUser($user);
            
            // Редирект на главную
            header('Location: index.php');
            exit();
            
        } catch (AuthenticationException $e) {
            $this->redirectWithError('index.php', 'login_false', $e->getMessage());
        }
    }
    
    private function redirectWithError(string $url, string $error, string $value = ''): void {
        $params = [$error => $value ?: '1'];
        header('Location: ' . $url . '?' . http_build_query($params));
        exit();
    }
}

// ============================================================================
// ПРИМЕР 7: Работа с сессиями
// ============================================================================

class SessionService {
    /**
     * Инициализация сессии (вызывать один раз в начале приложения)
     */
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            // Безопасные настройки сессии
            ini_set('session.cookie_httponly', '1');
            ini_set('session.cookie_secure', '1'); // Только для HTTPS
            ini_set('session.use_strict_mode', '1');
            
            session_start();
        }
    }
    
    /**
     * Установить пользователя в сессию
     */
    public function setUser(array $user): void {
        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user['id'] ?? null;
    }
    
    /**
     * Получить текущего пользователя
     */
    public function getUser(): ?array {
        return $_SESSION['user'] ?? null;
    }
    
    /**
     * Проверить авторизацию
     */
    public function isAuthenticated(): bool {
        return isset($_SESSION['user']) && !empty($_SESSION['user']);
    }
    
    /**
     * Выход из системы
     */
    public function logout(): void {
        $_SESSION = [];
        
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        session_destroy();
    }
    
    /**
     * Генерация CSRF токена
     */
    public function generateCsrfToken(): string {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Проверка CSRF токена
     */
    public function validateCsrfToken(string $token): bool {
        return isset($_SESSION['csrf_token']) 
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}

// ============================================================================
// ПРИМЕР 8: Использование в реальном коде
// ============================================================================

/**
 * Пример использования в index.php или auth.php
 */

// Инициализация (один раз в начале приложения)
SessionService::start();
$db = Database::getInstance();

// Создание сервисов
$authService = new AuthService($db);
$sessionService = new SessionService();
$authController = new AuthController($authService, $sessionService);

// Обработка запроса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    match($_POST['action']) {
        'login' => $authController->login(),
        'register' => $registrationController->register(),
        default => throw new Exception('Unknown action')
    };
}
