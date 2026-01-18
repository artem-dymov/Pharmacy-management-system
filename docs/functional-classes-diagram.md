# Діаграма основних функціональних класів бізнес-логіки

## 1. Доменні моделі та зв'язки

```mermaid
classDiagram
    direction TB

    class User {
        +string name
        +string email
        +string password
        +string avatar
        +HasRoles()
        +Notifiable()
    }

    class Category {
        +string name
    }

    class Supplier {
        +string name
        +string email
        +string phone
        +string company
        +string address
        +string description
        +SoftDeletes
    }

    class Purchase {
        +string name
        +float price
        +int quantity
        +string image
        +date expiry_date
        +int category_id
        +int supplier_id
        +Notifiable()
    }

    class Product {
        +int purchase_id
        +float price
        +float discount
        +string description
        +SoftDeletes
        +Notifiable()
    }

    class Sales {
        +int product_id
        +int quantity
        +float total_price
        +SoftDeletes
    }

    Category "1" --> "*" Purchase : category_id
    Supplier "1" --> "*" Purchase : supplier_id
    Purchase "1" --> "*" Product : purchase_id
    Product "1" --> "*" Sales : product_id
    User ..> Category : управління
    User ..> Purchase : управління
    User ..> Sales : управління
```

## 2. Контролери (шар застосунку)

| Контролер | Відповідальність | Основні моделі |
|-----------|------------------|----------------|
| **Controller** | Базовий клас (AuthorizesRequests, ValidatesRequests) | — |
| **DashboardController** | Панель управління, зведення (продажі, категорії, прострочені, користувачі) | Sales, Category, Purchase, User |
| **CategoryController** | CRUD категорій товарів | Category |
| **ProductController** | CRUD товарів (ціна, знижка, опис); прив’язка до Purchase | Product, Purchase |
| **PurchaseController** | CRUD закупівель (назва, ціна, кількість, термін, постачальник) | Purchase, Category, Supplier |
| **SalesController** | Продажі: створення/редагування/видалення; зменшення quantity у Purchase; подія PurchaseOutStock при низькому залишку | Sales, Product, Purchase |
| **SupplierController** | CRUD постачальників | Supplier |
| **ReportController** | Звіти за період (sales, products, purchases) | Sales, Product, Purchase |
| **UserController** | Користувачі, профіль, ролі, аватар | User, Role |
| **RoleController** | CRUD ролей та прив’язка дозволів | Role, Permission (Spatie) |
| **PermissionController** | CRUD дозволів | Permission (Spatie) |
| **SettingController** | Загальні налаштування (SavesSettings) | Setting (QCod) |
| **BackupController** | Резервне копіювання (додаток, БД) | — |
| **NotificationController** | Робота зі сповіщеннями користувача | User, Notifications |
| **Auth\LoginController** | Вхід | User |
| **Auth\RegisterController** | Реєстрація, assignRole(‘sales-person’) | User, Role |
| **Auth\ForgotPasswordController** | Відновлення пароля | User |
| **Auth\LogoutController** | Вихід | — |

## 3. Події та сповіщення

```mermaid
flowchart LR
    subgraph Події
        PurchaseOutStock
    end

    subgraph Слухачі
        NotifyStockAlert
    end

    subgraph Сповіщення
        StockAlert
    end

    PurchaseOutStock --> NotifyStockAlert : handle
    NotifyStockAlert --> StockAlert : User::notify
    StockAlert --> User : broadcast / DB
```

**Логіка:**
- **PurchaseOutStock** — викликається з `SalesController` при `quantity <= 1` або `<= 3` після продажу.
- **NotifyStockAlert** — отримує подію, перебирає `User::all()`, відправляє `StockAlert` кожному.
- **StockAlert** — нотифікація про низький залишок (Stock Alert).

## 4. Зовнішні залежності

| Компонент | Призначення |
|-----------|-------------|
| **Spatie: Role, Permission** | Ролі та дозволи (HasRoles у User) |
| **Setting (QCod\AppSettings)** | Ключ-значення налаштувань (валюта, лого, тощо) |

## 5. Загальна схема залежностей

```mermaid
flowchart TB
    subgraph "HTTP / UI"
        DashboardController
        CategoryController
        ProductController
        PurchaseController
        SalesController
        SupplierController
        ReportController
        UserController
        RoleController
        PermissionController
        SettingController
        BackupController
        NotificationController
    end

    subgraph "Доменні моделі"
        User
        Category
        Supplier
        Purchase
        Product
        Sales
    end

    subgraph "Події"
        PurchaseOutStock
        NotifyStockAlert
        StockAlert
    end

    SalesController --> Product
    SalesController --> Purchase
    SalesController --> Sales
    SalesController --> PurchaseOutStock

    PurchaseOutStock --> NotifyStockAlert
    NotifyStockAlert --> StockAlert
    NotifyStockAlert --> User

    ProductController --> Product
    ProductController --> Purchase

    PurchaseController --> Purchase
    PurchaseController --> Category
    PurchaseController --> Supplier

    ReportController --> Sales
    ReportController --> Product
    ReportController --> Purchase

    UserController --> User
    RoleController --> User
    CategoryController --> Category
    SupplierController --> Supplier
```

---

*Діаграма побудована за структурою проєкту Pharmacy Management System (Laravel).*
