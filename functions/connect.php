<?php 
	// Загрузка переменных окружения из .env (если файл существует)
	if (file_exists(__DIR__ . '/../.env')) {
		$lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
		foreach ($lines as $line) {
			if (strpos(trim($line), '#') === 0) continue; // Пропустить комментарии
			list($name, $value) = explode('=', $line, 2);
			$_ENV[trim($name)] = trim($value);
		}
	}
	
	// Получение параметров подключения из переменных окружения или значения по умолчанию
	$host = isset($_ENV['DB_HOST']) ? $_ENV['DB_HOST'] : 'localhost';
	$user = isset($_ENV['DB_USER']) ? $_ENV['DB_USER'] : 'a0766296_phoenix_bd';
	$pass = isset($_ENV['DB_PASS']) ? $_ENV['DB_PASS'] : 'cifiparuad';
	$dbname = isset($_ENV['DB_NAME']) ? $_ENV['DB_NAME'] : 'a0766296_phoenix_bd';
	$port = isset($_ENV['DB_PORT']) ? (int)$_ENV['DB_PORT'] : 3306;
	$socket = isset($_ENV['DB_SOCKET']) ? $_ENV['DB_SOCKET'] : null;
	
	// Для MAMP на macOS обычно нужен сокет
	// Автоматическое определение сокета для MAMP, если порт 8889
	if ($port == 8889 && !$socket) {
		$possible_sockets = [
			'/Applications/MAMP/tmp/mysql/mysql.sock',
			'/tmp/mysql.sock',
			'/var/mysql/mysql.sock',
			'/Applications/MAMP/Library/bin/mysql/mysql.sock'
		];
		foreach ($possible_sockets as $possible_socket) {
			if (file_exists($possible_socket)) {
				$socket = $possible_socket;
				break;
			}
		}
	}
	
	// Подключение к базе данных
	// Для MAMP может потребоваться указать сокет
	if ($socket && file_exists($socket)) {
		$mysql = @new mysqli($host, $user, $pass, $dbname, $port, $socket);
	} else {
		// Если сокет не указан или не существует, пробуем без него
		$mysql = @new mysqli($host, $user, $pass, $dbname, $port);
	}
	
	// Проверка подключения
	if ($mysql->connect_error) {
		error_log("Database connection failed: " . $mysql->connect_error);
		// Более информативное сообщение об ошибке
		$error_msg = 'Ошибка подключения к базе данных. ';
		if (strpos($mysql->connect_error, 'No such file or directory') !== false) {
			$error_msg .= 'MySQL сервер не запущен или неправильно настроен. ';
			$error_msg .= 'Проверьте, что MySQL запущен и доступен.';
		} elseif (strpos($mysql->connect_error, 'Unknown database') !== false) {
			$error_msg .= 'База данных "' . $dbname . '" не существует. ';
			$error_msg .= 'Запустите скрипт create_database.php для создания базы данных.';
		} else {
			$error_msg .= $mysql->connect_error;
		}
		die($error_msg);
	}
	
	// Установка кодировки
	$mysql->set_charset("utf8mb4");
?>