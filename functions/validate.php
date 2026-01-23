<?php
/**
 * Функции валидации входных данных
 */

/**
 * Валидация и санитизация входных данных
 * 
 * @param mixed $data Данные для валидации
 * @param string $type Тип валидации: 'email', 'int', 'float', 'string'
 * @return mixed|false Валидированные данные или false при ошибке
 */
function validateInput($data, $type = 'string') {
    if ($data === null || $data === '') {
        return false;
    }
    
    $data = trim($data);
    
    switch($type) {
        case 'email':
            return filter_var($data, FILTER_VALIDATE_EMAIL) ? $data : false;
            
        case 'int':
            $value = filter_var($data, FILTER_VALIDATE_INT);
            return $value !== false ? $value : false;
            
        case 'float':
            $value = filter_var($data, FILTER_VALIDATE_FLOAT);
            return $value !== false ? $value : false;
            
        case 'string':
        default:
            // Санитизация строки
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Экранирование вывода для защиты от XSS
 * 
 * @param string $string Строка для экранирования
 * @return string Экранированная строка
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Безопасная проверка массива/результата запроса на пустоту
 * Заменяет count($var) == 0 для предотвращения ошибок с null
 * 
 * @param mixed $value Значение для проверки (может быть массив, null, false)
 * @return bool true если значение пустое или null
 */
function isEmpty($value) {
    return empty($value);
}
