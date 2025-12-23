# Profile Picture Upload Application

This Laravel application demonstrates how to handle file uploads, specifically user profile pictures, storing them in the filesystem and recording their paths in a MySQL database.

## 🛠 Database Structure

The application uses a single table named **`profiles`** to store user information and image paths.

### Schema (`create_profiles_table`)

| Column Name       | Type           | Description                                                   |
| :---------------- | :------------- | :------------------------------------------------------------ |
| `id`              | `BIGINT`       | Primary Key, Auto-incrementing.                               |
| `name`            | `VARCHAR(255)` | Optional display name for the user.                           |
| `profile_picture` | `VARCHAR(255)` | Stores the relative file path (e.g., `uploads/17032745.jpg`). |
| `created_at`      | `TIMESTAMP`    | Record creation time.                                         |
| `updated_at`      | `TIMESTAMP`    | Record update time.                                           |

---

## 🚀 How It Works

### 1. File Upload Logic (`ProfileController`)

The core logic resides in `app/Http/Controllers/ProfileController.php`.

1.  **Validation**:
    The system validates the incoming request to ensure:

    -   `profile_picture` is present.
    -   The file is an **Image** (jpeg, png, jpg, gif).
    -   The file size is **Max 2MB** (`max:2048`).

    ```php
    $request->validate([
        'name' => 'nullable|string|max:255',
        'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);
    ```

2.  **File Processing**:

    -   A unique filename is generated using the current timestamp: `time() . '.' . extension`.
    -   The file is moved to the **`public/uploads`** directory.

    ```php
    $imageName = time().'.'.$request->profile_picture->extension();
    $request->profile_picture->move(public_path('uploads'), $imageName);
    ```

3.  **Database Entry**:
    -   A new record is created in the `profiles` table.
    -   The `profile_picture` column saves the path: `'uploads/' . $imageName`.

### 2. Frontend Integration

-   **Form**: The upload form in `create.blade.php` uses `enctype="multipart/form-data"` to support file transmission.
-   **Display**: Images are displayed using the `asset()` helper function, which points to the `public` directory.
    ```html
    <img src="{{ asset($profile->profile_picture) }}" ... />
    ```

---

## 📂 Project Structure

-   **`app/Models/Profile.php`**: Eloquent model representing the `profiles` table.
-   **`app/Http/Controllers/ProfileController.php`**: Handles upload, validation, and retrieval logic.
-   **`database/migrations/..._create_profiles_table.php`**: Defines the database schema.
-   **`public/uploads/`**: Directory where uploaded images are physically stored.
-   **`resources/views/profiles/`**:
    -   `index.blade.php`: Gallery view of all profiles.
    -   `create.blade.php`: Upload form with preview.
    -   `show.blade.php`: Single profile detail view.

## ⚡ Quick Start

1.  **Install Dependencies**:
    ```bash
    composer install
    ```
2.  **Setup Database**:
    -   Configure `.env` with your MySQL credentials.
    -   Run Migrations:
        ```bash
        php artisan migrate
        ```
3.  **Run Server**:
    ```bash
    php artisan serve
    ```
