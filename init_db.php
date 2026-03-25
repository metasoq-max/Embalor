<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0775, true);
}

migrateDatabase();

echo "Database initialized successfully.\n";
