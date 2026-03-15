<?php

require_once __DIR__ . '/../../app/config/SessionManager.php';
require_once __DIR__ . '/../../app/config/helpers.php';

SessionManager::start();

if (SessionManager::has('admin_id')) {
    SessionManager::destroy();
}

redirect(url('public/admin/login.php'));
