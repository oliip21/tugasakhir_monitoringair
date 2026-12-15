<?php
declare(strict_types=1);

// Copy to config.local.php and set local, least-privilege credentials.
return [
    'db_host' => '127.0.0.1',
    'db_name' => 'water_monitor_demo',
    'db_user' => 'water_monitor_app',
    'db_password' => 'SET_LOCALLY_NOT_IN_GIT',
    'device_token' => 'REPLACE_WITH_RANDOM_LAB_TOKEN',
];
