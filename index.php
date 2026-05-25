<?php
require_once 'config/db.php';
require_once 'config/app.php';

// Load Models
require_once 'app/models/UserModel.php';
require_once 'app/models/CustomerModel.php';
require_once 'app/models/OrderModel.php';
require_once 'app/models/VehicleModel.php';
require_once 'app/models/VehicleTypeModel.php';
require_once 'app/models/InvoiceModel.php';
require_once 'app/models/LocationModel.php';
require_once 'app/models/SettingModel.php';

$page = $_GET['page'] ?? 'login';

$routes = [
    // Auth
    'login'        => 'app/controllers/AuthController.php',
    'register'     => 'app/controllers/AuthController.php',
    'logout'       => 'app/controllers/AuthController.php',

    // Dashboard redirect
    'dashboard'    => 'app/controllers/DashboardController.php',

    // Admin
    'admin_dashboard'     => 'app/controllers/AdminController.php',
    'admin_users'         => 'app/controllers/AdminUsersController.php',
    'admin_vehicles'      => 'app/controllers/AdminVehiclesController.php',
    'admin_vehicle_types' => 'app/controllers/AdminVehicleTypesController.php',
    'admin_pricing'       => 'app/controllers/AdminPricingController.php',
    'admin_settings'      => 'app/controllers/AdminSettingsController.php',
    'admin_backup'        => 'app/controllers/AdminBackupController.php',

    // Coordinator
    'coordinator_dashboard' => 'app/controllers/CoordinatorController.php',
    'coordinator_cluster'   => 'app/controllers/CoordinatorClusterController.php',
    'coordinator_suggest'   => 'app/controllers/CoordinatorSuggestController.php',
    'coordinator_alerts'    => 'app/controllers/CoordinatorAlertController.php',
    'coordinator_report'    => 'app/controllers/CoordinatorReportController.php',

    // Driver
    'driver_dashboard'  => 'app/controllers/DriverController.php',
    'driver_update_gps' => 'app/controllers/DriverGpsController.php',

    // Accountant
    'accountant_dashboard' => 'app/controllers/AccountantController.php',

    // Customer
    'customer_dashboard' => 'app/controllers/CustomerController.php',

    // Unauthorized
    'unauthorized' => 'app/views/auth/unauthorized.php',
];

if (array_key_exists($page, $routes)) {
    require_once $routes[$page];
} else {
    http_response_code(404);
    echo '<h2>404 - Trang không tồn tại</h2>';
}