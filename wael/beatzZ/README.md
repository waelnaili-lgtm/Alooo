## BeatzZ (XAMPP PHP + MySQL)

### 1) Install database (phpMyAdmin)
- Start **Apache** + **MySQL** in XAMPP.
- Open `http://localhost/phpmyadmin`
- Go to **Import**
- Choose file: `C:\xampp\htdocs\wael\beatzZ\install.sql`
- Click **Go**
  - If you already imported the old SQL once, import again (it drops + recreates the table).

### 2) Open the website
- Home page (pics + prices): `http://localhost/wael/beatzZ/`
- Products page: `http://localhost/wael/beatzZ/products.php`
- Login page: `http://localhost/wael/beatzZ/login.php`
- Admin dashboard: `http://localhost/wael/beatzZ/admin/index.php`

### 3) Demo accounts
- **User**: `user` / `user123`
- **Admin**: `admin` / `admin123`

### Notes
- Database has **one table**: `products`
- Only **one primary key**: `products.id`
- Admin dashboard actions:
  - **Add product**
  - **Register sale** (decreases stock, increases sold, updates revenue KPIs)

