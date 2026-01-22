# 🔧 Настройка MySQL для локальной разработки

## Проблема: "No such file or directory"

Эта ошибка означает, что MySQL сервер не запущен или неправильно настроен.

---

## 🚀 Быстрый старт

### Вариант 1: Использовать встроенный PHP сервер БД (если есть)

Если у вас уже установлен MySQL через Homebrew или MAMP:

```bash
# Проверьте, запущен ли MySQL
brew services list | grep mysql

# Или для MAMP
# Запустите MAMP и убедитесь, что MySQL запущен
```

### Вариант 2: Установить MySQL через Homebrew (macOS)

```bash
# Установка MySQL
brew install mysql

# Запуск MySQL
brew services start mysql

# Или запуск вручную
mysql.server start

# Проверка статуса
brew services list
```

### Вариант 3: Использовать MAMP (рекомендуется для macOS)

1. Скачайте MAMP: https://www.mamp.info/en/downloads/
2. Установите и запустите MAMP
3. Убедитесь, что MySQL запущен в панели MAMP
4. Обычно MySQL работает на порту 8889 в MAMP

### Вариант 4: Использовать Docker

```bash
docker run --name mysql-phoenix -e MYSQL_ROOT_PASSWORD=password -e MYSQL_DATABASE=phoenix_bd -p 3306:3306 -d mysql:8.0
```

---

## ⚙️ Настройка подключения

### Если используете MAMP:

Создайте или обновите `.env` файл:

```
DB_HOST=localhost
DB_PORT=8889
DB_USER=root
DB_PASS=root
DB_NAME=phoenix_bd
```

### Если используете стандартный MySQL:

```
DB_HOST=localhost
DB_PORT=3306
DB_USER=root
DB_PASS=your_password
DB_NAME=phoenix_bd
```

### Если используете сокет (для некоторых конфигураций macOS):

```
DB_HOST=localhost
DB_PORT=3306
DB_SOCKET=/tmp/mysql.sock
DB_USER=root
DB_PASS=your_password
DB_NAME=phoenix_bd
```

---

## 🔍 Проверка подключения

### 1. Проверьте, запущен ли MySQL:

```bash
# macOS
ps aux | grep mysql

# Или через Homebrew
brew services list
```

### 2. Проверьте подключение через командную строку:

```bash
mysql -u root -p -h localhost
```

### 3. Создайте тестовый скрипт:

Создайте `test_db.php`:

```php
<?php
require 'functions/connect.php';
echo "Подключение успешно!";
$mysql->close();
?>
```

Запустите:
```bash
php test_db.php
```

---

## 🛠️ Решение проблем

### Проблема: MySQL не запускается

```bash
# Очистка процессов
sudo killall mysqld

# Перезапуск
brew services restart mysql
# или
mysql.server restart
```

### Проблема: Неправильный порт

Проверьте порт MySQL:
```bash
lsof -i :3306
# или для MAMP
lsof -i :8889
```

### Проблема: Неправильный сокет

Найдите сокет MySQL:
```bash
mysql_config --socket
# или
find /tmp -name "mysql.sock" 2>/dev/null
```

Добавьте путь к сокету в `.env`:
```
DB_SOCKET=/tmp/mysql.sock
```

---

## 📝 Создание базы данных

Если база данных еще не создана:

```bash
mysql -u root -p
```

Затем в MySQL:

```sql
CREATE DATABASE phoenix_bd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'phoenix_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON phoenix_bd.* TO 'phoenix_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Обновите `.env`:
```
DB_USER=phoenix_user
DB_PASS=your_password
DB_NAME=phoenix_bd
```

---

## ✅ Быстрая проверка

1. ✅ MySQL запущен?
2. ✅ Порт правильный? (3306 или 8889 для MAMP)
3. ✅ База данных существует?
4. ✅ Пользователь и пароль правильные?
5. ✅ `.env` файл создан и заполнен?

---

**После настройки MySQL, страница регистрации должна работать без ошибок!**
