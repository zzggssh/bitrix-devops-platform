# Мебельная компания - Bitrix CMS

Проект интернет-магазина мебели на базе Bitrix CMS с Docker.

## 🚀 Быстрый старт

1. **Клонируйте репозиторий**
   ```bash
   git clone https://github.com/your-username/bitrix-furniture-store.git
   cd bitrix-furniture-store
   ```

2. **Настройте окружение**
   - Скопируйте `.env.example` в `.env`
   - Отредактируйте настройки в `.env`

3. **Запустите проект**
   ```bash
   docker-compose up -d
   ```
   - Сайт будет доступен по адресу: http://localhost:8083
   - phpMyAdmin: http://localhost:8082

## 🔧 Требования

- Docker 20.10+
- Docker Compose 2.0+

## 📦 Установка

1. Инициализируйте Bitrix:
   ```bash
   docker-compose exec php php /var/www/html/install_bitrix.sh
   ```

2. Создайте базу данных (если не создана автоматически):
   ```bash
   docker-compose exec db mysql -u root -p${MYSQL_ROOT_PASSWORD} -e "CREATE DATABASE IF NOT EXISTS ${MYSQL_DATABASE} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

## 🔒 Безопасность

- По умолчанию включен режим разработки
- На продакшене установите `DISPLAY_ERRORS=Off` в `.env`
- Не забудьте сменить пароли в `.env`

## 📝 Лицензия

MIT
