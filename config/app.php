<?php
/**
 * Application-wide configuration.
 */

return [
    'app_name' => 'Task Manager',
    'base_url' => getenv('APP_URL') ?: 'http://localhost:8000',
    'env'      => getenv('APP_ENV') ?: 'development',
    'session_name' => 'task_manager_session',
];
