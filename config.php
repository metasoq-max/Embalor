<?php

declare(strict_types=1);

const APP_NAME = 'Embalor';
const APP_URL = 'http://localhost:8000';

// غيّر هذا إلى MySQL إذا أردت لاحقًا.
const DB_DSN = 'sqlite:' . __DIR__ . '/database/embalor.sqlite';
const DB_USER = null;
const DB_PASS = null;

const UPLOAD_DIR = __DIR__ . '/uploads';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
