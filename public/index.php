<?php
declare(strict_types=1);

session_start();
$config = require __DIR__ . '/../config/config.php';
date_default_timezone_set($config['app']['timezone']);

require __DIR__ . '/../src/Support/Database.php';
require __DIR__ . '/../src/Support/helpers.php';
require __DIR__ . '/../src/Support/Csrf.php';
require __DIR__ . '/../src/Support/Auth.php';
require __DIR__ . '/../src/Models/User.php';
require __DIR__ . '/../src/Models/Medicine.php';
require __DIR__ . '/../src/Models/Supplier.php';
require __DIR__ . '/../src/Models/Sale.php';
require __DIR__ . '/../src/Controllers/AuthController.php';
require __DIR__ . '/../src/Controllers/DashboardController.php';
require __DIR__ . '/../src/Controllers/MedicineController.php';
require __DIR__ . '/../src/Controllers/SupplierController.php';
require __DIR__ . '/../src/Controllers/SaleController.php';

use App\Support\Database;
use App\Support\Auth;
use App\Support\Csrf;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\MedicineController;
use App\Controllers\SupplierController;
use App\Controllers\SaleController;

Database::configure($config['db']);
$route = $_GET['route'] ?? 'dashboard';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$publicRoutes = ['login', 'register'];
if (!in_array($route, $publicRoutes, true) && !Auth::check()) {
    redirect('index.php?route=login');
}

try {
    switch ($route) {
        case 'login': (new AuthController())->login(); break;
        case 'register': (new AuthController())->register(); break;
        case 'logout': (new AuthController())->logout(); break;
        case 'dashboard': (new DashboardController())->index(); break;
        case 'medicines': (new MedicineController())->index(); break;
        case 'medicine-form': (new MedicineController())->form(); break;
        case 'medicine-save': (new MedicineController())->save(); break;
        case 'medicine-delete': (new MedicineController())->delete(); break;
        case 'suppliers': (new SupplierController())->index(); break;
        case 'supplier-form': (new SupplierController())->form(); break;
        case 'supplier-save': (new SupplierController())->save(); break;
        case 'supplier-delete': (new SupplierController())->delete(); break;
        case 'sales': (new SaleController())->index(); break;
        case 'sale-create': (new SaleController())->create(); break;
        case 'api-medicines': (new MedicineController())->apiSearch(); break;
        default: http_response_code(404); render('errors/404', ['title' => 'Page not found']);
    }
} catch (Throwable $e) {
    error_log((string)$e);
    http_response_code(500);
    render('errors/500', ['title' => 'Something went wrong']);
}
