<?php
/**
 * Инициализация сессии с безопасными настройками
 * Использовать вместо session_start() в начале каждого файла
 */

if (session_status() === PHP_SESSION_NONE) {
    // Безопасные настройки сессии
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    
    // Для HTTPS (раскомментировать если используется HTTPS)
    // ini_set('session.cookie_secure', '1');
    
    session_start();
}
