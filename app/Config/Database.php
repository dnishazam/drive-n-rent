<?php

namespace Config;

use CodeIgniter\Database\Config;

class Database extends Config
{
    /**
     * Directory that holds migrations and seeds
     */
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;

    /**
     * Default database group
     */
    public string $defaultGroup = 'default';

    /**
     * Default database connection
     */
    public array $default = [
        'DSN'       => '',
        'hostname'  => 'localhost',          // Usually localhost
        'username'  => 'DriveNRent.unisza.work',         // Your DB username
        'password'  => 'drivenrent123',   // Your DB password
        'database'  => 'DriveNRent.unisza.work',         // Your DB name
        'DBDriver'  => 'MySQLi',
        'DBPrefix'  => '',
        'pConnect'  => false,
        'DBDebug'   => true,                 // Set to false in production
        'charset'   => 'utf8mb4',
        'DBCollat'  => 'utf8mb4_general_ci',
        'swapPre'   => '',
        'encrypt'   => false,
        'compress'  => false,
        'strictOn'  => false,
        'failover'  => [],
        'port'      => 3306,
        'numberNative' => false,
        'foundRows' => false,
        'dateFormat' => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    /**
     * Testing database (do not use in production)
     */
    public array $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => 'root',
        'password'    => '',
        'database'    => ':memory:',
        'DBDriver'    => 'SQLite3',
        'DBPrefix'    => 'db_',
        'pConnect'    => false,
        'DBDebug'     => true,
        'charset'     => 'utf8',
        'DBCollat'    => '',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => false,
        'failover'    => [],
        'port'        => 3306,
        'foreignKeys' => true,
        'busyTimeout' => 1000,
        'dateFormat'  => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    public function __construct()
    {
        parent::__construct();

        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}
