<?php

return [
    'except' => ['ignition.*'],
    'groups' => [
        'debug' => ['ignition.*'],
        'admin' => ['admin::*'],
        'auth' => ['auth::*'],
    ],
];
