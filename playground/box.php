<?php

use function Laravel\Prompts\box;

require __DIR__.'/../vendor/autoload.php';

box('All systems operational.');

box('PHP ^8.2  ·  47 packages  ·  23 outdated', title: 'Project Health');

box(
    message: "Route cache .......... cleared\nConfig cache ......... cleared\nView cache ........... cleared",
    title: 'Cache Status',
    footer: 'Completed in 0.42s',
    color: 'green',
    info: 'v1.2',
);
