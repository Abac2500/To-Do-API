# To‑Do API

Простой REST API для управления задачами (To‑Do List).

## Задача
Реализовать CRUD‑операции над сущностью "Задача" с полями: `title`, `description`, `status`.

- Создание: `POST /api/tasks`
- Список: `GET /api/tasks`
- Просмотр: `GET /api/tasks/{id}`
- Обновление: `PUT /api/tasks/{id}`
- Удаление: `DELETE /api/tasks/{id}`

Валидация: 
- `title` — обязательное непустое строковое поле;
- `description` — строка, может быть `null`;
- `status` — одно из: `pending`, `in_progress`, `done`.

Главная страница `/` возвращает текстовую заглушку без оформления.

## Стек
- PHP 8.2
- Laravel 12
- База данных: MySQL (прод) / SQLite in‑memory (авто для тестов)

## Схема данных
Таблица `tasks`:
- `id` — PK
- `title` — string, not null
- `description` — text, nullable
- `status` — enum(`pending`,`in_progress`,`done`), по умолчанию `pending`
- `created_at`, `updated_at`

## Эндпоинты
Префикс: `/api`

- POST `/api/tasks`
  - Тело: `{ "title": "...", "description": "...", "status": "pending|in_progress|done" }`
  - Ответ: `201 Created` + JSON созданной задачи

- GET `/api/tasks`
  - Ответ: `200 OK` + JSON массив задач

- GET `/api/tasks/{id}`
  - Ответ: `200 OK` + JSON задачи

- PUT `/api/tasks/{id}`
  - Тело: любое подмножество полей
  - Ответ: `200 OK` + JSON обновлённой задачи

- DELETE `/api/tasks/{id}`
  - Ответ: `204 No Content` без тела

Примеры curl:
```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Test","description":"Demo"}'

curl http://localhost:8000/api/tasks

curl http://localhost:8000/api/tasks/1

curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"done"}'

curl -X DELETE http://localhost:8000/api/tasks/1
```

## Быстрый старт
1. Скопируйте `.env.example` в `.env` и задайте доступы к MySQL:
   - `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
2. Установите зависимости и сгенерируйте ключ:
   - `composer install`
   - `php artisan key:generate`
   - `npm i`
   - `npm run build`
3. Примените миграции:
   - `php artisan migrate:fresh --seed`
4. Запустите сервер разработки:
   - `php artisan serve`
5. Откройте `http://localhost:8000/` — увидите текстовую заглушку `To-Do REST API`.

## Тесты
- Запуск: `composer test` или `php artisan test`
- Тесты используют SQLite in‑memory и автоматически применяют миграции.
- Покрытие включает:
  - успешный CRUD‑поток;
  - валидацию данных;

## Структура
- Роуты API: `routes/api.php`
- Роуты WEB (заглушка): `routes/web.php`
- Контроллер: `app/Http/Controllers/TaskController.php`
- Модель: `app/Models/Task.php`
- Миграция: `database/migrations/*_create_tasks_table.php`
- Валидация: `app/Http/Requests/StoreTaskRequest.php`, `UpdateTaskRequest.php`
- Тесты: `tests/Feature/*.php`

## Лицензия
MIT
