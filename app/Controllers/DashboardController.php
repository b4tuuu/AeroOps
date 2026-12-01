<?php
declare(strict_types=1);

namespace AeroOps\Controllers;

use AeroOps\Core\View;
use AeroOps\Models\Dashboard;

final class DashboardController
{
    public function index(): void
    {
        View::render('dashboard/index', ['summary' => Dashboard::summary()]);
    }
}
