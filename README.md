# ⬡ Hexa Framework v1.0

A lightweight PHP MVC framework engineered for developers seeking Laravel-inspired developer experience without the architectural weight. Hexa delivers a streamlined toolkit featuring an expressive query builder, native template engine, intelligent CLI scaffolding, and PSR-compliant dependency injection container.

---

## Quick Start

```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Run migrations
php verse migrate

# Start dev server
php verse start
# → http://localhost:8000
```

---

## Directory Structure

```
hexa/
├── app/
│   ├── Actions/
│   ├── Contracts/
│   │   ├── Repository/
│   │   └── Service/
│   ├── Controllers/
│   ├── Domain/
│   │   ├── Aggregates/
│   │   ├── Entities/
│   │   ├── Events/
│   │   ├── Listeners/
│   │   └── Specifications/
│   ├── DTOs/
│   │   ├── Payment/
│   │   └── User/
│   ├── Enums/
│   ├── Exceptions/
│   │   ├── Domain/
│   │   ├── Http/
│   │   └── Infrastructure/
│   ├── Http/
│   │   ├── Kernel.php
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   ├── Resources/
│   │   └── Responses/
│   ├── Infrastructure/
│   │   ├── External/
│   │   ├── Persistence/
│   │   └── Queue/
│   ├── Models/
│   ├── Observers/
│   ├── Policies/
│   ├── Repositories/
│   ├── Rules/
│   ├── Services/
│   ├── Traits/
│   ├── UseCases/
│   │   ├── Commands/
│   │   ├── Handlers/
│   │   └── Queries/
│   └── ValueObjects/
│
├── bootstrap/
│   ├── bindings.php
│   └── events.php
│
├── config/
│
├── core/
│   ├── Database/
│   └── Stubs/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   ├── css/
│   ├── js/
│   ├── .htaccess
│   └── index.php
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       ├── errors/
│       └── layouts/
│
├── routes/
│   └── web.php
│
├── storage/
│   └── framework/
│       └── views/
│
├── tests/
│   ├── Feature/
│   │   ├── Api/
│   │   └── Web/
│   ├── Integration/
│   └── Unit/
│       ├── Application/
│       ├── Domain/
│       └── Infrastructure/
│
├── .env
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── phpunit.xml
├── README.md
├── verse
└── verse.bat
```

---

## Routing

```php
// routes/web.php
use Hexa\Core\Route;
use Hexa\App\Controllers\ProductController;

// Basic verbs
Route::get('/products',        [ProductController::class, 'index']);
Route::post('/products',       [ProductController::class, 'store']);
Route::put('/products/{id}',   [ProductController::class, 'update']);
Route::delete('/products/{id}',[ProductController::class, 'destroy']);

// Dynamic params are injected into the controller method:
// public function show(Request $request, int $id): string

// Full CRUD resource in one line:
Route::resource('/products', ProductController::class);

// With middleware:
Route::get('/dashboard', [DashController::class, 'index'], ['auth']);

// Closure routes:
Route::get('/', function () {
    return view('welcome');
});
```

---

## Controllers

```php
namespace Hexa\App\Controllers;

use Hexa\Core\Controller;
use Hexa\Core\Request;
use Hexa\App\Models\Product;

class ProductController extends Controller
{
    public function index(): string
    {
        $products = (new Product())->orderBy('created_at', 'DESC')->get();
        return $this->render('products.index', compact('products'));
    }

    public function store(Request $request): never
    {
        // Validates input; redirects back with errors on failure
        $data = $this->validate($request, [
            'name'  => 'required|min:3|max:100',
            'price' => 'required|numeric',
        ]);

        (new Product())->create($data);
        $this->redirectWith('/products', 'success', 'Product created!');
    }

    public function destroy(Request $request, int $id): never
    {
        (new Product())->delete($id);
        $this->redirectWith('/products', 'success', 'Deleted.');
    }
}
```

---

## Models & Query Builder

```php
namespace Hexa\App\Models;

use Hexa\Core\Model;

class Product extends Model
{
    protected string $table    = 'products';
    protected array  $fillable = ['name', 'price', 'category'];
}
```

```php
$m = new Product();

// Fetch all
$m->all();

// Query builder (chainable)
$m->where('category', '=', 'electronics')
  ->where('price', '>', 100)
  ->orderBy('price', 'DESC')
  ->limit(10)
  ->get();

// Find by PK
$m->find(5);
$m->findOrFail(5);   // throws RuntimeException if not found

// First matching
$m->where('slug', '=', 'iphone')->first();

// Count
$m->where('active', '=', 1)->count();

// Create / Update / Delete
$m->create(['name' => 'MacBook', 'price' => 20000000]);
$m->update(5, ['price' => 18000000]);
$m->delete(5);

// Raw query escape hatch
$m->raw("SELECT * FROM products WHERE price BETWEEN :min AND :max", [
    'min' => 1000, 'max' => 5000
])->fetchAll();
```

---

## Glass Template Engine

Views use the `.glass.php` extension. They're compiled once and cached in `storage/framework/views/`.

```html
{{-- resources/views/products/index.glass.php --}} @if($products)
@foreach($products as $product)
<p>{{ $product->name }}</p>
{{-- escaped --}}
<p>{!! $product->description !!}</p>
{{-- raw / unescaped --}} @endforeach @else
<p>No products found.</p>
@endif @auth
<a href="/dashboard">Dashboard</a>
@endauth @guest
<a href="/login">Login</a>
@endguest

<form method="POST" action="/products">
  @csrf
  <input name="name" />
  <button>Save</button>
</form>

<form method="POST" action="/products/5">@csrf @method('PUT') ...</form>

@error('name')
<span class="error">{{ $errors['name'][0] }}</span>
@enderror @include('partials.header')
```

---

## Middleware

### Register in Kernel

```php
// app/Http/Kernel.php
protected array $named = [
    'auth'  => \Hexa\App\Http\Middleware\Authenticate::class,
    'guest' => \Hexa\App\Http\Middleware\RedirectIfAuthenticated::class,
    'admin' => \Hexa\App\Http\Middleware\AdminOnly::class,
];
```

### Create a Middleware

```bash
php verse make:middleware AdminOnly
```

```php
class AdminOnly implements \Hexa\Core\Middleware
{
    public function handle(Request $request): void
    {
        $user = session()->get('user');
        if (!$user || $user['role'] !== 'admin') {
            abort(403);
        }
    }
}
```

### Use in Routes

```php
Route::get('/admin', [AdminController::class, 'index'], ['auth', 'admin']);
```

---

## Service Container

```php
// In Application.php or a service provider
app()->container->singleton(PaymentService::class, function () {
    return new PaymentService(env('STRIPE_KEY'));
});

// Resolve anywhere
$payment = app()->container->make(PaymentService::class);

// Auto-wiring: if PaymentService's constructor type-hints
// another registered class, it's resolved automatically.
```

---

## Validation Rules

| Rule        | Description                       |
| ----------- | --------------------------------- |
| `required`  | Field must not be empty           |
| `email`     | Must be a valid email format      |
| `min:N`     | String length ≥ N                 |
| `max:N`     | String length ≤ N                 |
| `numeric`   | Must be a number                  |
| `alpha`     | Letters only                      |
| `confirmed` | Must match `{field}_confirmation` |

On failure, the user is redirected back with flash errors. In your view:

```html
@error('email')
<p class="error">{{ $errors['email'][0] }}</p>
@enderror

<input name="email" value="{{ old('email') }}" />
```

---

## Verse CLI

```bash
# Start dev server
php verse start

# Make model + migration + resource controller + seeder
php verse make:model Product -mcsr

# Individual generators
php verse make:controller ProductController --resource
php verse make:migration create_products_table
php verse make:middleware AdminOnly
php verse make:view products.index

# Database
php verse migrate
php verse migrate:fresh
php verse migrate:fresh --seed
php verse db:seed
php verse db:seed --class=ProductSeeder
```

---

## Environment (.env)

```dotenv
APP_NAME=Hexa
APP_ENV=local
APP_DEBUG=true

DB_DRIVER=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=hexa_db
DB_USER=root
DB_PASS=
```

---

## Helper Functions

| Function               | Description                  |
| ---------------------- | ---------------------------- |
| `app()`                | Get the Application instance |
| `session()`            | Get the Session instance     |
| `env('KEY', $default)` | Read .env value              |
| `asset('css/app.css')` | Generate public asset URL    |
| `redirect('/url')`     | Redirect to URL              |
| `back()`               | Redirect to previous URL     |
| `flash('key')`         | Read a flash message         |
| `old('field')`         | Get previous input value     |
| `csrf_token()`         | Get CSRF token string        |
| `csrf_field()`         | Render hidden CSRF input     |
| `method_field('PUT')`  | Render hidden \_method input |
| `abort(404)`           | Abort with HTTP error code   |

---

## Developer

### 👨‍💻 Lead Developer

**Akmal Raditya Wijaya**
_Framework Architect & Core Maintainer_

[![Email](https://img.shields.io/badge/Email-shinobukocho3346%40gmail.com-EA4335?logo=gmail&logoColor=white)](mailto:shinobukocho3346@gmail.com)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Akmal__Raditya__Wijaya-0A66C2?logo=linkedin&logoColor=white)](https://linkedin.com/in/akmal-raditya-wijaya)
[![GitHub](https://img.shields.io/badge/GitHub-@4lyaya-181717?logo=github&logoColor=white)](https://github.com/4lyaya)

**Core Expertise:** PHP Architecture • Laravel Ecosystem • Node.js Runtime • Database Design • API Engineering

MIT License · Hexa v1.0
