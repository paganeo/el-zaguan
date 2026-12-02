<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/Env.php';
require_once __DIR__ . '/../src/Database/Connection.php';
require_once __DIR__ . '/../src/Database/Schema.php';
require_once __DIR__ . '/../src/Models/Reservation.php';

use App\Config\Env;
use App\Database\Connection;
use App\Database\Schema;
use App\Models\Reservation;

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "This script must be run from the command line.\n");
    exit(1);
}

Env::load(__DIR__ . '/../.env');
$days = max(1, Env::int('RESERVATION_RETENTION_DAYS', 90));

$pdo = Connection::get();
Schema::migrate($pdo);

$deleted = Reservation::purgeOlderThanDays($pdo, $days);
echo "Purged {$deleted} reservation(s) older than {$days} days.\n";
