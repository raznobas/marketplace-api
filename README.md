## Маркетплейс API - тестовое задание

Цель: сделать endpoint `GET /api/products` со списком товаров, фильтрацией, сортировкой и
пагинацией. Код написан с прицелом на production: контроллер тонкий, вся логика в сервисе и
репозитории, валидация в Request, ответ через Resource.

## Архитектурное решение

- `ProductIndexRequest` — валидация и приведение типов для query.
- `ProductService` — бизнес-логика формирования списка.
- `ProductRepositoryInterface` + `EloquentProductRepository` — слой доступа к данным.
- `ProductResource` — контракт ответа.
- `ProductSort` (enum) — набор допустимых сортировок.

Такой подход упрощает тестирование и масштабирование (например, смену источника данных).

## Запуск через Docker

1. `cp .env.example .env`
2. `docker-compose up -d --build`
3. Открыть `http://localhost:8000`

Контейнер при старте выполнит `composer install` и `php artisan migrate`.
Если нужны демо-данные: `docker-compose exec app php artisan db:seed`.

## Локальный запуск

1. `cp .env.example .env`
2. `composer install`
3. `php artisan key:generate`
4. `php artisan migrate`
5. `php artisan serve`

## Тестирование

`php artisan test`

## Пример запроса

`GET /api/products?q=phone&price_from=100&price_to=500&category_id=1&in_stock=true&rating_from=4&sort=price_desc&per_page=10&page=1`

## Пример ответа

```json
{
  "data": [
    {
      "id": 12,
      "name": "Super Phone",
      "price": 499.99,
      "category_id": 1,
      "in_stock": true,
      "rating": 4.7,
      "created_at": "2026-01-15T12:30:00.000000Z",
      "updated_at": "2026-01-15T12:30:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost:8000/api/products?page=1",
    "last": "http://localhost:8000/api/products?page=3",
    "prev": null,
    "next": "http://localhost:8000/api/products?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 3,
    "path": "http://localhost:8000/api/products",
    "per_page": 10,
    "to": 10,
    "total": 25
  }
}
```

## Ручная проверка

1. `GET /api/products` — отдает `data`, `links`, `meta`.
2. `GET /api/products?per_page=5&page=2` — пагинация.
3. `GET /api/products?price_from=100&price_to=500` — фильтр цены.
4. `GET /api/products?in_stock=true&rating_from=4` — фильтры флага и рейтинга.
5. `GET /api/products?sort=price_desc` — сортировка.
