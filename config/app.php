<?php
declare(strict_types=1);
use App\Core\Env;   

return [
    'name' => Env::get('APP_NAME', 'HookRelay'),
    'env' => Env::get('APP_ENV', 'production'),
    'debug' => filter_var(Env::get('APP_DEBUG', 'true'), FILTER_VALIDATE_BOOL),
    'url' => Env::get('APP_URL', 'http://localhost:8000'),
    'log_path' => dirname(__DIR__) . '/storage/logs/app.log'
];