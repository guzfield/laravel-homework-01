# Домашнее задание — Реализация REST API

## Описание проекта

В рамках домашнего задания реализован REST API для управления автомобилями с авторизацией пользователей через Laravel Sanctum.

Проект продолжает предыдущие домашние работы по Laravel.

## Используемые технологии

- PHP
- Laravel 13.45.0
- Laravel Sanctum
- Laravel UI
- SQLite
- Composer
- Bootstrap
- Vite
- REST API
- JSON

На момент выполнения домашнего задания (07.12.2026) версия Laravel 13.45.0 является актуальной.

## Реализованный функционал

- Установка и настройка Laravel Sanctum.
- Выпуск API-токенов по email и паролю.
- Получение информации об авторизованном пользователе.
- Создание модели Car, миграции и ресурсного контроллера с помощью Artisan.
- Реализация всех CRUD-операций для автомобилей.
- Защита API-маршрутов через middleware `auth:sanctum`.
- Валидация входящих данных.
- Ограничение частоты запросов на выпуск токенов.

## Структура таблицы cars

| Поле | Тип данных | Описание |
|---|---|---|
| id | BIGINT | Первичный ключ |
| brand | VARCHAR(255) | Марка автомобиля |
| model | VARCHAR(255) | Модель автомобиля |
| price | DECIMAL(12,2) | Стоимость автомобиля |
| created_at | TIMESTAMP | Дата создания |
| updated_at | TIMESTAMP | Дата обновления |

Для стоимости автомобиля используется десятичный тип данных с двумя знаками после точки.

Типы данных указаны согласно миграции Laravel с учётом особенностей SQLite.

## API-маршруты

| Метод | Маршрут | Назначение |
|---|---|---|
| POST | /api/tokens/create | Выпуск токена |
| GET | /api/user | Информация о пользователе |
| GET | /api/cars | Список автомобилей |
| POST | /api/cars | Создание автомобиля |
| GET | /api/cars/{car} | Просмотр автомобиля |
| PUT/PATCH | /api/cars/{car} | Обновление автомобиля |
| DELETE | /api/cars/{car} | Удаление автомобиля |

Все маршруты, кроме выпуска токена, защищены middleware `auth:sanctum`.

Ресурсные маршруты автомобилей зарегистрированы с помощью:

```php
Route::apiResource('cars', CarController::class);
```

## Установка и запуск проекта

### 1. Клонирование репозитория

```bash
git clone -b homework-4 https://github.com/guzfield/laravel-homework-01.git

cd laravel-homework-01
```

### 2. Установка зависимостей

```bash
composer install
```

### 3. Настройка окружения

```bash
cp .env.example .env

php artisan key:generate
```

В файле `.env` должно быть указано:

```env
DB_CONNECTION=sqlite
```

### 4. Создание базы данных и выполнение миграций

```bash
touch database/database.sqlite

php artisan migrate
```

### 5. Установка frontend-зависимостей

```bash
npm ci

npm run build
```

### 6. Запуск локального сервера

```bash
php artisan serve
```

После запуска приложение доступно по адресу:

http://127.0.0.1:8000

---

## Проверка REST API

Для проверки API используется инструмент `curl`.

### 1. Регистрация пользователя

Открыть в браузере:

http://127.0.0.1:8000/register

Зарегистрировать нового пользователя.

### 2. Получение API-токена

```bash
curl -i -X POST http://127.0.0.1:8000/api/tokens/create \
  -H "Accept: application/json" \
  --data-urlencode "email=user@example.com" \
  --data-urlencode "password=YOUR_PASSWORD" \
  --data-urlencode "device_name=TestDevice"
```

Необходимо указать email и пароль зарегистрированного пользователя.

Ожидаемый статус: `201 Created`.

Пример ответа:

```json
{
    "token": "YOUR_TOKEN"
}
```

Полученный токен необходимо использовать в заголовке Authorization последующих запросов.

### 3. Получение информации о пользователе

```bash
curl -i http://127.0.0.1:8000/api/user \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

Ожидаемый статус: `200 OK`.

### 4. Создание автомобиля

```bash
curl -i -X POST http://127.0.0.1:8000/api/cars \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"brand":"Volvo","model":"XC90","price":4000000}'
```

Ожидаемый статус: `201 Created`.

### 5. Получение списка автомобилей

```bash
curl -i http://127.0.0.1:8000/api/cars \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

Ожидаемый статус: `200 OK`.

### 6. Получение одного автомобиля

```bash
curl -i http://127.0.0.1:8000/api/cars/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

Ожидаемый статус: `200 OK`.

### 7. Обновление автомобиля

```bash
curl -i -X PATCH http://127.0.0.1:8000/api/cars/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"price":4500000}'
```

Ожидаемый статус: `200 OK`.

### 8. Удаление автомобиля

```bash
curl -i -X DELETE http://127.0.0.1:8000/api/cars/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

Ожидаемый статус: `204 No Content`.

> **Важно:** в примерах необходимо заменить `YOUR_TOKEN` на полученный API-токен, а ID автомобиля — на фактический ID созданной записи.

---

## Проверка защиты API

Запрос без токена:

```bash
curl -i http://127.0.0.1:8000/api/cars \
  -H "Accept: application/json"
```

Ожидаемый статус: `401 Unauthorized`.

Ответ:

```json
{
    "message": "Unauthenticated."
}
```

## Проверка валидации

Попытка создания автомобиля с отрицательной стоимостью:

```bash
curl -i -X POST http://127.0.0.1:8000/api/cars \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"brand":"Volvo","model":"XC90","price":-1000}'
```

Ожидаемый статус: `422 Unprocessable Content`.

---

## Результаты ручного тестирования

| Проверка | HTTP-статус | Результат |
|---|---|---|
| Доступ без токена | 401 | ✅ Успешно |
| Неверный пароль | 422 | ✅ Успешно |
| Выпуск токена | 201 | ✅ Успешно |
| Получение данных пользователя | 200 | ✅ Успешно |
| Создание автомобиля | 201 | ✅ Успешно |
| Получение списка автомобилей | 200 | ✅ Успешно |
| Просмотр автомобиля | 200 | ✅ Успешно |
| Обновление автомобиля через PATCH | 200 | ✅ Успешно |
| Удаление автомобиля | 204 | ✅ Успешно |
| Запрос удалённого автомобиля | 404 | ✅ Успешно |
| Отрицательная стоимость автомобиля | 422 | ✅ Успешно |

**Все 11 ручных проверок успешно пройдены.**

## Безопасность

- Пароли пользователей хранятся в хешированном виде.
- API-токены хранятся в базе данных в хешированном виде.
- Пароль и remember_token исключены из JSON-ответа с информацией о пользователе.
- Защищённые маршруты требуют авторизации.
- Выпуск токенов ограничен пятью запросами в минуту.
- Файл `.env`, локальная база данных и реальные API-токены не публикуются в репозитории.

## Выполнение технического задания

- [x] Использована актуальная версия Laravel.
- [x] Установлен Laravel Sanctum.
- [x] Создан маршрут POST /api/tokens/create.
- [x] Создан маршрут GET /api/user.
- [x] С помощью Artisan созданы модель, миграция и ресурсный контроллер для сущности cars.
- [x] Настроена структура таблицы cars.
- [x] Создан защищённый Route::apiResource.
- [x] Реализованы все пять методов ресурсного контроллера.
- [x] Выполнено ручное тестирование REST API.

## Итог

Все пункты технического задания реализованы.

Работоспособность REST API проверена вручную с помощью curl.

Отдельный PUT-запрос, автоматические тесты и установка проекта с чистого клона отдельно не проверялись.