## 🏗️ Архитектура

- **Containerization**: Docker + Docker Compose
- **Web Server**: Nginx 1.25 (reverse proxy)
- **Application**: PHP 8.1-FPM с OPcache
- **Database**: MySQL 8.0 с utf8mb4
- **Admin Interface**: phpMyAdmin

## 🚀 Развертывание

### Prerequisites
- Docker 20.10+
- Docker Compose 2.0+

### 1. Environment Configuration
```bash
cp .env.example .env

vim .env
```

### 2. Infrastructure as Code
```bash
docker-compose up -d

docker-compose ps
docker-compose logs -f
```

### 3. Database Setup
```bash
docker-compose exec php php /var/www/html/install_bitrix.sh

docker-compose exec db mysql -u root -p${MYSQL_ROOT_PASSWORD} \
  -e "CREATE DATABASE IF NOT EXISTS ${MYSQL_DATABASE} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

## 🌐 Service Endpoints

| Service | Internal Port | External Port | URL |
|---------|---------------|---------------|-----|
| Nginx (Web) | 80 | 8083 | http://localhost:8083 |
| phpMyAdmin | 80 | 8082 | http://localhost:8082 |
| MySQL | 3306 | - | Internal only |
| PHP-FPM | 9000 | - | Internal only |

## ⚡ Performance Optimization

### PHP Configuration
- **Memory Limit**: 512MB
- **OPcache**: Enabled (128MB)
- **Max Execution Time**: 300s
- **Upload Max Filesize**: 64MB

### Nginx Optimization
- **Gzip Compression**: Level 5
- **Client Max Body Size**: 64MB
- **Static Files Caching**: max
- **Keep-alive Timeout**: 65s

### Database Performance
- **Character Set**: utf8mb4_unicode_ci
- **SQL Mode**: None (Bitrix compatible)
- **Connection Pool**: Configured via health checks

## 🔧 DevOps Practices

### Health Checks & Monitoring
```bash
docker-compose exec db mysqladmin ping -h localhost
docker-compose exec php php -v

docker-compose logs -f --tail=100
```

### Backup & Recovery
```bash
docker-compose exec db mysqldump -u root -p${MYSQL_ROOT_PASSWORD} ${MYSQL_DATABASE} > backup.sql

docker-compose exec -T db mysql -u root -p${MYSQL_ROOT_PASSWORD} ${MYSQL_DATABASE} < backup.sql
```

### Production Deployment
```bash
export DISPLAY_ERRORS=Off
export COMPOSE_PROJECT_NAME=bitrix_prod

docker-compose down && docker-compose up -d --build
```

### Environment Variables
| Переменная | Описание | Пример |
|-----------|----------|--------|
| `COMPOSE_PROJECT_NAME` | Имя проекта | `bitrix_prod` |
| `MYSQL_ROOT_PASSWORD` | Пароль root MySQL | `secure_password` |
| `MYSQL_DATABASE` | Имя БД | `bitrix` |
| `DISPLAY_ERRORS` | Режим отладки | `Off` |
| `TIMEZONE` | Часовой пояс | `Europe/Moscow` |

## 🐳 Docker Configuration

### Multi-stage Build
- **Base**: PHP 8.1-FPM Alpine
- **Extensions**: gd, intl, pdo_mysql, mysqli, mbstring, xml, zip, opcache
- **Optimization**: OPcache с 128MB memory consumption

### Network Architecture
```
┌─────────────┐    ┌─────────────┐    ┌─────────────┐
│   Nginx     │────│  PHP-FPM    │────│   MySQL     │
│  :8083      │    │  :9000      │    │   :3306     │
└─────────────┘    └─────────────┘    └─────────────┘
       │                   │                   │
       └───────────────────┼───────────────────┘
                           │
                   ┌─────────────┐
                   │ phpMyAdmin  │
                   │   :8082     │
                   └─────────────┘
```

## 🔒 Безопасность

- Environment variables из `.env` (не в Git)
- Отключен display_errors на продакшене
- Ограничен доступ к системным директориям Bitrix
- Health checks для всех сервисов
- Регулярные бэкапы БД

## � Troubleshooting

### Common Issues
```bash
docker-compose down && docker-compose up -d --build

docker-compose logs php
docker-compose logs nginx
docker-compose logs db

docker-compose down -v
docker system prune -f
docker-compose up -d --build
```

### Database Connection Issues
```bash
docker-compose exec db mysql -u root -p${MYSQL_ROOT_PASSWORD} -e "SHOW DATABASES;"

docker-compose exec db mysql -u ${MYSQL_USER} -p${MYSQL_PASSWORD} -e "SELECT 1;"
```

### Performance Issues
```bash
docker stats

docker-compose exec php php -r "opcache_reset();"
```

## 🔄 CI/CD Integration

### GitHub Actions Example
```yaml
name: Deploy
on: [push]
jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - name: Deploy to production
        run: |
          docker-compose -f docker-compose.prod.yml up -d --build
```

## �📝 Лицензия

MIT
