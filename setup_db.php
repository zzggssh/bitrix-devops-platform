<?php
$dbConfig = <<<EOD
<?php
\$DBType = "mysql";
\$DBHost = "db";
\$DBLogin = "bitrix";
\$DBPassword = "bitrix";
\$DBName = "bitrix";
\$DBDebug = false;
\$DBDebugToFile = false;

\$DBConnectOptions = [
    'MYSQLI' => [
        'SET NAMES utf8mb4',
        'SET collation_connection = "utf8mb4_unicode_ci"',
        'SET sql_mode = ""',
    ],
];

define("BX_FILE_PERMISSIONS", 0644);
define("BX_DIR_PERMISSIONS", 0755);
@umask(~(BX_FILE_PERMISSIONS | BX_DIR_PERMISSIONS) & 0777);

define("BX_UTF", true);
mb_internal_encoding("UTF-8");
EOD;

file_put_contents('/var/www/html/bitrix/php_interface/dbconn.php', $dbConfig);

$settings = [
    'utf_mode' => [
        'value' => true,
        'readonly' => true,
    ],
    'cache_flags' => [
        'value' => [
            'config_options' => 3600,
            'site_domain' => 3600,
        ],
        'readonly' => false,
    ],
    'cookies' => [
        'value' => [
            'secure' => false,
            'http_only' => true,
        ],
        'readonly' => false,
    ],
    'exception_handling' => [
        'debug' => true,
        'handled_errors_types' => E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE,
        'exception_errors_types' => E_ALL & ~E_NOTICE & ~E_STRICT,
        'log' => [
            'settings' => [
                'file' => '/var/www/html/bitrix/modules/error.log',
                'log_size' => 1000000,
            ],
        ],
    ],
    'connections' => [
        'value' => [
            'default' => [
                'className' => '\\Bitrix\\Main\\DB\\MysqliConnection',
                'host' => 'db',
                'database' => 'bitrix',
                'login' => 'bitrix',
                'password' => 'bitrix',
                'options' => 2,
            ],
        ],
        'readonly' => true,
    ],
];

file_put_contents('/var/www/html/bitrix/.settings.php', '<?php\nreturn ' . var_export($settings, true) . ';');

echo "Database configuration has been set up.\n";
?>
