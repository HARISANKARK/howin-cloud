# Database Migrations and Seeders - Summary

## Created Migration Files

All migration files have been created in `database/migrations/` with timestamp `2025_11_25`:

### 1. **2025_11_25_000001_create_account_categories_table.php**
- Creates `account_categories` table
- Fields: id, name, deleted_at (soft deletes), timestamps

### 2. **2025_11_25_000002_create_payment_methods_table.php**
- Creates `payment_methods` table
- Fields: id, name, cash_method_id, credit_method_id, bank_method_id, deleted_at, timestamps

### 3. **2025_11_25_000003_create_account_heads_table.php**
- Creates `account_heads` table
- Fields: id, name, account_category_id, address, contact_number, wage, gstin, gst_type, created_by, deleted_at, timestamps
- Foreign keys: account_category_id → account_categories, created_by → users

### 4. **2025_11_25_000004_create_account_methods_table.php**
- Creates `account_methods` table
- Fields: id, name (600 chars), deleted_at, timestamps

### 5. **2025_11_25_000005_create_account_transactions_table.php**
- Creates `account_transactions` table
- Fields: id, date, account_category_id, account_head_id, type (INCOME/EXPENSE), payment_method_id, account_method_id, amount, cash_payment, credit_payment, bank_payment, remarks, created_by, deleted_at, timestamps
- Foreign keys: account_category_id, account_head_id, payment_method_id, account_method_id, created_by

---

## Created Seeder Files

All seeder files have been created in `database/seeders/`:

### 1. **UserSeeder.php**
Seeds 2 users:
- Editor (editor@gmail.com) - password: 'password'
- Super Admin (superadmin@gmail.com) - password: 'password'

### 2. **RoleSeeder.php**
Seeds 2 roles:
- editor
- super-admin

### 3. **PermissionSeeder.php**
Seeds 10 permissions:
- create, view, edit, delete
- account_categories, account_heads, account_methods, account_transactions
- dashboard, accounts

### 4. **RoleHasPermissionSeeder.php**
Assigns all 10 permissions to both roles (editor and super-admin)

### 5. **ModelHasRoleSeeder.php**
Assigns roles to users:
- User 1 (Editor) → editor role
- User 2 (Super Admin) → super-admin role

### 6. **AccountCategorySeeder.php**
Seeds 4 account categories:
- Customer
- Vendor
- Staff
- Driver

### 7. **PaymentMethodSeeder.php**
Seeds 9 payment methods:
- Credit, Cash, Bank
- Cash + Credit, Cash + Bank, Credit + Bank
- UPI, Cash + UPI, Credit + UPI

### 8. **DatabaseSeeder.php** (Updated)
Main seeder that calls all seeders in the correct order:
1. UserSeeder
2. RoleSeeder, PermissionSeeder, RoleHasPermissionSeeder, ModelHasRoleSeeder
3. AccountCategorySeeder, PaymentMethodSeeder

---

## How to Run

### Run Migrations:
```bash
php artisan migrate
```

### Run Seeders:
```bash
php artisan db:seed
```

### Or run both together (fresh migration with seeding):
```bash
php artisan migrate:fresh --seed
```

---

## Notes

1. **Dependencies**: The migrations are numbered sequentially to ensure proper table creation order
2. **Foreign Keys**: Proper foreign key constraints are added where relationships exist
3. **Soft Deletes**: All account-related tables use soft deletes (deleted_at column)
4. **Password**: Default password for seeded users is 'password' (hashed)
5. **Spatie Permission**: The seeders work with the Spatie Laravel Permission package
