<?php

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
|
| This project currently uses a simple user-management module and does not
| implement login/session authentication. No Eloquent user provider is
| configured. If login is added later, implement it with the project's
| required Raw SQL approach.
|
*/

return [
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],
    'guards' => [],
    'providers' => [],
    'passwords' => [],
    'password_timeout' => 10800,
];
