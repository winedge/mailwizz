<?php declare(strict_types=1);
if (!defined('MW_PATH')) {
    exit('No direct script access allowed');
}

return [
    'components' => [
        'db' => [
            'connectionString' => 'mysql:host=127.0.0.1;port=3306;dbname=mailer',
            'username' => 'root',
            'password' => 'dEmnY3UuXUdFQd540bwcOWUX',
            'tablePrefix' => '',
        ],
    ],
    'params' => [
        'email.custom.header.prefix' => 'X-MW-',
    ],
];
