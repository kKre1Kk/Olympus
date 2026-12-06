# Olympus — лабораторная №6: Laravel REST API

Продолжение проекта Olympus (ЛР №3–5). Реализован расширенный уровень.

## Что добавлено

- Laravel Passport (OAuth2): API защищён через `auth:api`.
- Основная сущность `God`: GET списка и одной записи, POST и PUT.
- Вспомогательная сущность `Comment`: GET списка и одной записи, POST и PUT.
- В JSON комментария вложена информация о боге (`god`).
- В JSON бога и комментария есть `is_friend`: проверяется дружба владельца соответствующей записи с пользователем, чей токен передан в запросе.
- Веб-приложение ЛР №3–5 сохранено; токены создаются и отзываются из собственного профиля.

## Где находится реализация

| Путь | Назначение |
|---|---|
| `bootstrap/app.php` | Подключение API-маршрутов |
| `config/auth.php` | Passport guard `api`, web guard оставлен сессионным |
| `app/Models/User.php` | Поддержка OAuth-токенов Passport |
| `routes/api.php` | 8 маршрутов, защищённых `auth:api` |
| `app/Http/Controllers/Api/GodController.php` | GET/POST/PUT для богов |
| `app/Http/Controllers/Api/CommentController.php` | GET/POST/PUT для комментариев |
| `app/Http/Resources/GodResource.php` | Формат JSON бога и поле `is_friend` |
| `app/Http/Resources/CommentResource.php` | JSON комментария со вложенным богом |
| `app/Http/Controllers/ApiTokenController.php` | Создание и отзыв токенов |
| `app/Http/Controllers/UserController.php` | Список токенов только в своём профиле |
| `resources/views/users/show.blade.php` | Форма создания токена |
| `tests/Feature/RestApiTest.php` | Автоматические API-тесты |

## Установка после получения изменений

В корне проекта выполни:

```bash
composer install
php artisan install:api --passport
php artisan test
php artisan serve
```

Команда `install:api --passport` добавляет Laravel Passport, публикует его конфигурацию и миграции, создаёт ключи OAuth2. Если Laravel спросит, запускать ли миграции и создавать ли personal access client, соглашайся. Файл `routes/api.php` уже добавлен в проект; если команда сообщит, что он существует, не перезаписывай его.

Если Passport уже установлен, повторно выполнять `install:api --passport` не нужно; достаточно `php artisan migrate`.

Ключи Passport и файл `.env` не добавляй в Git.

## Получение токена

1. Войди в Olympus через браузер.
2. Открой свой профиль.
3. Нажми «Создать API-токен».
4. Скопируй токен — полный токен показывается один раз.
5. В Postman выбери Authorization → Bearer Token и вставь токен. Добавь заголовок `Accept: application/json`.

## API-маршруты

Все запросы требуют заголовок `Authorization: Bearer <токен>`.

| Метод | URL | Действие |
|---|---|---|
| GET | `/api/gods` | Список богов |
| GET | `/api/gods/1` | Один бог |
| POST | `/api/gods` | Создать бога |
| PUT | `/api/gods/1` | Обновить своего бога |
| GET | `/api/comments` | Список комментариев с данными богов |
| GET | `/api/comments/1` | Один комментарий с данными бога |
| POST | `/api/comments` | Создать комментарий |
| PUT | `/api/comments/1` | Обновить свой комментарий |

Удаление в API не добавлялось, поскольку в задании требуются GET, POST и PUT. В веб-версии удаление осталось.

### POST /api/gods

```json
{
  "name": "Гермес",
  "badge": "Божество",
  "sphere": "Путешествия",
  "description": "Вестник богов"
}
```

Владелец записи берётся из токена, а не из JSON.

### POST /api/comments

```json
{
  "god_id": 1,
  "body": "Интересный миф!"
}
```

Автор комментария берётся из токена. В ответе комментария есть вложенный объект `god`.

### PUT /api/comments/1

```json
{
  "body": "Обновлённый комментарий"
}
```

Изменять бога может его владелец или администратор. Изменять комментарий может автор или администратор. Попытка изменить чужую запись возвращает 403.

## Проверка

- Без токена GET должен вернуть 401.
- Успешные GET возвращают 200.
- Успешные POST возвращают 201.
- Успешные PUT возвращают 200.
- Чужая запись не должна изменяться (403).
- Запусти `php artisan test`, чтобы проверить API и прежнюю веб-часть.

## На защите

- Контроллеры API валидируют данные и выполняют GET/POST/PUT.
- Ресурсы формируют JSON и добавляют `is_friend`.
- Passport проверяет Bearer-токен.
- Gate и Eloquent Events продолжают ограничивать изменение богов.
- Web-авторизация через сессию не заменяется API-авторизацией.
