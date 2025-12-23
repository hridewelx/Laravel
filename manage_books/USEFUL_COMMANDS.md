# Useful Laravel Commands Cheat Sheet

Here is a list of the most common commands you will use while developing in Laravel, explained simply.

---

## 1. Starting & Running

Commands to get your project moving.

| Command                      | Description                                                                            |
| :--------------------------- | :------------------------------------------------------------------------------------- |
| `php artisan serve`          | Starts the local development server at `http://localhost:8000`.                        |
| `php artisan optimize:clear` | Clears all caches (config, views, routes). Use this if your changes aren't showing up! |

---

## 2. Creating Things (Generators)

Laravel can write code for you. Use `make:` commands to create files.

| Command                                                 | Description                                                                                                 |
| :------------------------------------------------------ | :---------------------------------------------------------------------------------------------------------- |
| `php artisan make:model Book`                           | Creates a Model file (`Book.php`).                                                                          |
| `php artisan make:controller BookController`            | Creates a Controller file (`BookController.php`).                                                           |
| `php artisan make:controller BookController --resource` | Creates a Controller **pre-filled** with all 7 CRUD methods (index, create, store, etc.). **(Recommended)** |
| `php artisan make:migration create_books_table`         | Creates a database migration file to build a new table.                                                     |
| `php artisan make:model Book -m`                        | Shortcut! Creates the **Model** AND the **Migration** at the same time.                                     |

---

## 3. Database Management

Commands to manage your database tables.

| Command                        | Description                                                                                    |
| :----------------------------- | :--------------------------------------------------------------------------------------------- |
| `php artisan migrate`          | Runs your migration files to create/update tables in the database.                             |
| `php artisan migrate:rollback` | Undoes the last migration (e.g., if you made a mistake creating a table).                      |
| `php artisan migrate:fresh`    | **Warning!** Deletes ALL tables and re-creates them from scratch. Good for resetting your app. |

---

## 4. Inspection & Debugging

Commands to see what is happening under the hood.

| Command                  | Description                                                                      |
| :----------------------- | :------------------------------------------------------------------------------- |
| `php artisan route:list` | Shows a table of all URLs in your application and which Controller handles them. |
| `php artisan list`       | Shows a list of **ALL** available artisan commands.                              |

---

## ⚡ Pro Workflow Example

When starting a new feature (e.g., "Products"), a developer typically runs:

1.  `php artisan make:model Product -m`
    -   (Creates `Product.php` model and `create_products_table` migration)
2.  _Edit the migration file to add columns._
3.  `php artisan migrate`
    -   (Creates the table in DB)
4.  `php artisan make:controller ProductController --resource`
    -   (Creates the controller with empty methods)
5.  _Add `Route::resource('products', ProductController::class);` to `web.php`._
