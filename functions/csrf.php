<?php
/**
 * Функции для работы с CSRF токенами
 */

/**
 * Генерация CSRF токена
 * 
 * @return string CSRF токен
 */
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Проверка CSRF токена
 * 
 * @param string $token Токен для проверки
 * @return bool true если токен валиден
 */
function validateCsrfToken($token) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    
    return hash_equals($_SESSION['csrf_token'], $token);
}
