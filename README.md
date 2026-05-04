# Product Catalog

Каталог товаров с административной панелью на Laravel 10 + Vue 3 (Composition API) + Inertia.js + PostgreSQL.

Проект — выполнение тестового задания на позицию Junior Full‑Stack Developer (Laravel + Vue.js).

## Стек

- **Backend:** Laravel 10, Sanctum (token auth), API Resources, Form Request validation
- **Frontend:** Inertia.js + Vue 3 (Composition API), Tailwind CSS, Axios
- **БД:** PostgreSQL (с миграциями, фабриками и сидерами)
- **Инфра:** Docker Compose (php-fpm + nginx + postgres + node) — опционально
- **Тесты:** PHPUnit / Feature‑тесты API

## Возможности

Публичная часть:
- Список товаров с пагинацией (12 на странице) и информацией о категории (eager loading через `with`)
- Фильтрация по категории и поиск по названию/описанию (с debounce 300мс)
- Карточка товара по `/product/{id}`

Админ‑часть (требуется аутентификация по Sanctum-токену, токен в `localStorage`):
- Логин по `/login` (тестовый аккаунт `admin@example.com` / `password`)
- Список товаров с кнопками «Редактировать» / «Удалить» и «Добавить товар»
- Форма создания и редактирования товара с валидацией на фронте и сервере
- Подтверждение удаления через модальное окно
- Soft delete для товаров

API:
| Метод   | Путь                       | Описание                                | Auth |
|---------|----------------------------|-----------------------------------------|------|
| POST    | `/api/login`               | Получение Bearer-токена                 | —    |
| GET     | `/api/products`            | Список (пагинация, фильтр `category_id`/`search`) | —    |
| GET     | `/api/products/{id}`       | Карточка товара                         | —    |
| POST    | `/api/products`            | Создание товара                         | ✅   |
| PUT/PATCH | `/api/products/{id}`     | Обновление                              | ✅   |
| DELETE  | `/api/products/{id}`       | Soft delete                             | ✅   |
| GET     | `/api/categories`          | Все категории                           | —    |
| POST    | `/api/logout`              | Удаление текущего токена                | ✅   |

## Установка (без Docker)

Требования: PHP 8.1+, Composer 2, Node 18+, PostgreSQL 13+.

```bash
git clone <repo-url> product-catalog
cd product-catalog

# Backend
composer install
cp .env.example .env
php artisan key:generate

# Прописать креды БД в .env (DB_CONNECTION=pgsql, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
php artisan migrate --seed

# Frontend
npm install
npm run build           # для прод-сборки
# или
npm run dev             # для горячей перезагрузки

php artisan serve
```

Откройте http://127.0.0.1:8000.

## Установка (Docker)

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

Приложение: http://localhost:8080
Vite dev server: http://localhost:5173 (для разработки)

## Тестовый аккаунт

```
email:    admin@example.com
password: password
```

## Тесты

```bash
php artisan test
```

Тесты используют SQLite in‑memory, поэтому отдельная БД не нужна.

## Структура

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/ProductAdminController.php   Inertia: список и формы админки
│   │   ├── Api/AuthController.php             Sanctum login/logout/me
│   │   ├── Api/CategoryController.php         GET /api/categories
│   │   ├── Api/ProductController.php          REST CRUD товаров
│   │   ├── AuthPageController.php             Inertia: страница логина
│   │   └── ProductPageController.php          Inertia: каталог + карточка
│   ├── Requests/
│   │   ├── StoreProductRequest.php            Валидация при создании
│   │   └── UpdateProductRequest.php           Валидация при обновлении
│   └── Resources/
│       ├── CategoryResource.php
│       └── ProductResource.php
├── Models/
│   ├── Category.php           hasMany products
│   └── Product.php            belongsTo category, SoftDeletes, scopeFilter
database/
├── factories/                 ProductFactory, CategoryFactory
├── migrations/                categories, products (с soft delete)
└── seeders/                   DatabaseSeeder + Category/Product сидеры
resources/js/
├── Composables/
│   ├── useAuth.js             token/user, login/logout
│   ├── useDebouncedRef.js     дебаунс через customRef
│   └── useProductApi.js       CRUD API клиент
├── Components/
│   ├── ConfirmModal.vue       Модальное окно подтверждения
│   └── Pagination.vue         Постранички
├── Layouts/AppLayout.vue
└── Pages/
    ├── Admin/Products/{Index,Form}.vue
    ├── Auth/Login.vue
    └── Products/{Index,Show}.vue
tests/Feature/
├── AuthApiTest.php
├── CategoryApiTest.php
└── ProductApiTest.php
```

## Что реализовано из бонусных задач

- ✅ Docker / Docker Compose
- ✅ Soft Deletes для товаров
- ✅ Сидеры (категории + 40 товаров)
- ✅ Feature-тесты для API
- ✅ Композаблы (`useAuth`, `useProductApi`, `useDebouncedRef`)
- ✅ UI на Tailwind CSS
- ✅ Подтверждение удаления через модалку
- ✅ Дебаунс на поле поиска
