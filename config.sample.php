<?php
/**
 * Copy this file to config.php and fill in your own values.
 * config.php is ignored by git — never commit real passwords.
 */
return [
    // MySQL database (from your hosting control panel)
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'mariangas',
        'user' => 'db_user',
        'pass' => 'db_password',
    ],

    // Gmail account that sends the admin login codes.
    // 'pass' is a Google App Password (Google Account > Security > App passwords), not the normal password.
    'smtp' => [
        'host'      => 'smtp.gmail.com',
        'port'      => 465,
        'user'      => 'sender@gmail.com',
        'pass'      => 'xxxx xxxx xxxx xxxx',
        'from_name' => 'Marian Gas Admin',
    ],

    // Only these email addresses can log in to /admin
    'admin_emails' => [
        'owner@example.com',
    ],

    // Secret used once to run install.php (visit /install.php?key=THIS_VALUE)
    'install_key' => 'change-this-to-a-long-random-string',
];
