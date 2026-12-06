<?php
declare(strict_types=1);

/**
 * Route table used by the front controller (public/index.php).
 * page => [controller class, roles allowed (null = public page)]
 */
function routes(): array
{
    $routes = [
        'login' => ['AuthController', null],
        'register' => ['AuthController', null],
        'logout' => ['AuthController', null],
        'account' => ['AccountController', array_keys(ROLES)],
    ];
    $controllers = [
        'dashboard' => 'DashboardController', 'employees' => 'EmployeesController', 'leave' => 'LeaveController',
        'leave_approvals' => 'LeaveApprovalsController', 'hr_setup' => 'HrSetupController', 'trucks' => 'TrucksController',
        'drivers' => 'DriversController', 'dispatch' => 'DispatchController', 'rosters' => 'RostersController',
        'companies' => 'CompaniesController', 'locations' => 'LocationsController', 'requests' => 'RequestsController',
        'jobs' => 'JobsController', 'payments' => 'PaymentsController', 'rates' => 'RatesController',
        'reports' => 'ReportsController', 'users' => 'UsersController',
    ];
    foreach (nav_items() as [$page, , , $roles]) $routes[$page] = [$controllers[$page], $roles];
    return $routes;
}

/** Sidebar navigation: [page, label, icon, roles, group]. Also the source of each page's allowed roles. */
function nav_items(): array
{
    return [
        ['dashboard', 'Dashboard', 'speedometer2', ['admin', 'dispatcher', 'hr', 'company'], ''],
        ['employees', 'Employees', 'people', ['admin', 'hr'], 'Human Resources'],
        ['leave', 'Leave Requests', 'calendar-check', ['admin', 'hr', 'dispatcher'], 'Human Resources'],
        ['leave_approvals', 'Leave Approvals', 'clipboard-check', ['admin', 'hr'], 'Human Resources'],
        ['hr_setup', 'Departments & Leave Types', 'diagram-3', ['admin', 'hr'], 'Human Resources'],
        ['trucks', 'Trucks', 'truck', ['admin', 'dispatcher'], 'Dispatch'],
        ['drivers', 'Drivers', 'person-badge', ['admin', 'dispatcher'], 'Dispatch'],
        ['dispatch', 'Dispatch', 'send', ['admin', 'dispatcher'], 'Dispatch'],
        ['rosters', 'Rosters', 'calendar-week', ['admin', 'dispatcher'], 'Dispatch'],
        ['companies', 'Companies', 'building', ['admin', 'dispatcher', 'company'], 'Operations'],
        ['locations', 'Locations', 'geo-alt', ['admin', 'dispatcher', 'company'], 'Operations'],
        ['requests', 'Service Requests', 'inbox', ['admin', 'dispatcher', 'company'], 'Operations'],
        ['jobs', 'Job Tracking', 'box-seam', ['admin', 'dispatcher', 'company'], 'Operations'],
        ['payments', 'Driver Payments', 'cash-coin', ['admin'], 'Finance & Admin'],
        ['rates', 'Payment Rates', 'percent', ['admin'], 'Finance & Admin'],
        ['reports', 'Reports', 'bar-chart-line', ['admin', 'hr', 'dispatcher'], 'Finance & Admin'],
        ['users', 'Users & Roles', 'shield-lock', ['admin'], 'Finance & Admin'],
    ];
}
