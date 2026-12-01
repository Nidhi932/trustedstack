<?php

return [
    'production-flock-webhook-url' => 'https://api.flock.com/hooks/sendMessage/06572945-efe1-4a88-91ef-89afd99159f8',
    'staging-flock-webhook-url' => 'https://api.flock.com/hooks/sendMessage/61bc9ab0-f80b-4a96-896c-d5c59add2c0d',
    'production-email-config' => array(
        'from' => 'pejsonfileeditoradmin@media.net',
        'to' => ['projectcorp@media.net']
    ),
    'staging-email-config' => array(
        'from' => 'pejsonfileeditorstaging@media.net',
        'to' => ['jai.s@media.net','swapnil.r@media.net','hitesh.i@media.net','ayaz.j@media.net','sumit.p@media.net']
    ),
    'services' => [
        PE\FileEditor\Services\CustomMenuService::class,
    ]
];