# TEST CHECKLIST - Authentication Foundation (Phase 0)

## Prerequisites
- Ensure your `.env` file has correct database credentials
- MySQL database should be created and accessible

## Step 1: Run Migrations and Seeders

```bash
php artisan migrate:fresh --seed
```

**Expected Output:**
- All migrations should run successfully
- Seeders should execute in order: Roles → Cargos Directivos → Users
- You should see the sample user credentials printed at the end

## Step 2: Verify Database Structure

Check that all tables were created with proper structure:

```bash
php artisan tinker
```

### Check Roles Table
```php
\App\Models\Role::all();
```
**Expected:** 3 roles (equipo_directivo, docente, preceptor)

### Check Cargos Directivos Table
```php
\App\Models\CargoDirectivo::all();
```
**Expected:** 3 cargos (director, vicedirector, jefe_area)

### Check Users Table
```php
\App\Models\User::all();
```
**Expected:** 3 users with proper attributes (first_name, last_name, email, role_id, etc.)

## Step 3: Verify Relationships

### Test User → Role Relationship
```php
$user = \App\Models\User::first();
$user->role;
```
**Expected:** Should return the Role model associated with the user

```php
$user->role->slug;
```
**Expected:** Should return 'equipo_directivo'

### Test User → Cargo Directivo Relationship
```php
$directivo = \App\Models\User::whereHas('role', function($q) {
    $q->where('slug', 'equipo_directivo');
})->first();

$directivo->cargoDirectivo;
```
**Expected:** Should return the CargoDirectivo model

```php
$directivo->cargoDirectivo->slug;
```
**Expected:** Should return 'jefe_area'

### Test Role → Users Relationship
```php
$role = \App\Models\Role::where('slug', 'docente')->first();
$role->users;
```
**Expected:** Should return a collection with 1 user (Juan Pérez)

### Test Cargo Directivo → Users Relationship
```php
$cargo = \App\Models\CargoDirectivo::where('slug', 'jefe_area')->first();
$cargo->users;
```
**Expected:** Should return a collection with 1 user (María González)

## Step 4: Verify Business Rules

### Test 1: Equipo Directivo MUST have cargo_directivo_id
```php
$directivo = \App\Models\User::whereHas('role', function($q) {
    $q->where('slug', 'equipo_directivo');
})->first();

$directivo->cargo_directivo_id !== null;
```
**Expected:** Should return `true`

### Test 2: Non-Equipo Directivo MUST NOT have cargo_directivo_id
```php
$docente = \App\Models\User::whereHas('role', function($q) {
    $q->where('slug', 'docente');
})->first();

$docente->cargo_directivo_id === null;
```
**Expected:** Should return `true`

```php
$preceptor = \App\Models\User::whereHas('role', function($q) {
    $q->where('slug', 'preceptor');
})->first();

$preceptor->cargo_directivo_id === null;
```
**Expected:** Should return `true`

## Step 5: Test User Attributes

### Test User Attributes Exist
```php
$user = \App\Models\User::first();
$user->first_name;
$user->last_name;
$user->email;
$user->dni;
$user->is_active;
```
**Expected:** All attributes should exist and have proper values

### Test Active Users Query
```php
\App\Models\User::where('is_active', true)->count();
```
**Expected:** Should return `3`

## Step 6: Test Authentication

### Test Login Credentials
Try logging in with one of the seeded users:

**Equipo Directivo:**
- Email: `maria.gonzalez@escuela.edu`
- Password: `password123`

**Docente:**
- Email: `juan.perez@escuela.edu`
- Password: `password123`

**Preceptor:**
- Email: `ana.martinez@escuela.edu`
- Password: `password123`

### Verify Password Hashing
```php
$user = \App\Models\User::where('email', 'maria.gonzalez@escuela.edu')->first();
\Illuminate\Support\Facades\Hash::check('password123', $user->password);
```
**Expected:** Should return `true`

## Step 7: Test Complex Queries

### Get all Equipo Directivo members with their cargos
```php
\App\Models\User::with(['role', 'cargoDirectivo'])
    ->whereHas('role', function($q) {
        $q->where('slug', 'equipo_directivo');
    })->get();
```
**Expected:** Should return María González with her cargo loaded

### Get all active Docentes
```php
\App\Models\User::with('role')
    ->where('is_active', true)
    ->whereHas('role', function($q) {
        $q->where('slug', 'docente');
    })->get();
```
**Expected:** Should return Juan Pérez

### Count users by role
```php
$roles = \App\Models\Role::withCount('users')->get();
foreach ($roles as $role) {
    echo $role->name . ': ' . $role->users_count . PHP_EOL;
}
```
**Expected:**
- Equipo Directivo: 1
- Docente: 1
- Preceptor: 1

## Step 8: Exit Tinker
```php
exit
```

## Summary of Test Results

✅ **All tests should pass if:**
1. All migrations ran successfully
2. All 3 roles were seeded
3. All 3 cargo directivos were seeded
4. All 3 sample users were created
5. All relationships work bidirectionally
6. Business rules are enforced (equipo_directivo has cargo, others don't)
7. User attributes are properly set
8. Passwords are hashed correctly

## Next Steps

Once all tests pass, you can:
1. Implement API endpoints for user management
2. Add Sanctum authentication
3. Create controllers to handle CRUD operations
4. Add additional validation and business logic
5. Implement authorization policies
