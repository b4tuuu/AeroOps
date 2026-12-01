<?php
declare(strict_types=1);

namespace AeroOps\Models;

use AeroOps\Core\Database;

final class Dashboard
{
    public static function summary(): array
    {
        try {
            $db = Database::connection();
            return [
                'flights' => (int) $db->query("SELECT COUNT(*) FROM flights WHERE DATE(scheduled_time) = UTC_DATE() AND status <> 'cancelled'")->fetchColumn(),
                'open_tasks' => (int) $db->query("SELECT COUNT(*) FROM ground_tasks WHERE status IN ('pending','in_progress')")->fetchColumn(),
                'staff' => (int) $db->query("SELECT COUNT(*) FROM staff WHERE active = 1")->fetchColumn(),
                'vehicles' => (int) $db->query("SELECT COUNT(*) FROM vehicles WHERE status = 'available'")->fetchColumn(),
                'recent_flights' => $db->query("SELECT flight_number, movement_type, origin_destination, scheduled_time, status FROM flights ORDER BY scheduled_time ASC LIMIT 8")->fetchAll(),
                'connected' => true,
            ];
        } catch (\Throwable $e) {
            return ['flights' => 0, 'open_tasks' => 0, 'staff' => 0, 'vehicles' => 0, 'recent_flights' => [], 'connected' => false];
        }
    }
}
