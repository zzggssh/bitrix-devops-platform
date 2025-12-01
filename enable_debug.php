<?php
define("NOT_CHECK_PERMISSIONS", true);
$_SERVER["DOCUMENT_ROOT"] = __DIR__ . '/www';

// Включаем отладку
$settingsFile = $_SERVER["DOCUMENT_ROOT"] . '/bitrix/.settings.php';
$settings = [
    'debug' => true,
    'exception_handling' => [
        'debug' => true,
        'handled_errors_types' => E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE,
        'exception_errors_types' => E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE,
        'log' => [
            'settings' => [
                'file' => '/tmp/bitrix_debug.log',
                'log_size' => 1000000
            ]
        ]
    ]
];

file_put_contents($settingsFile, '<?php\nreturn ' . var_export($settings, true) . ';');

echo "Отладка включена. Проверьте /bitrix/ снова.";
