<?php

declare(strict_types=1);

require_once 'vendor/autoload.php';

return \Spiral\CodeStyle\Builder::create()
    ->include(__DIR__ . '/src')
    ->include(__DIR__ . '/tests')
    // Fixtures of the acceptance tests: their formatting is the test data
    ->exclude(__DIR__ . '/tests/Acceptance/Stub')
    ->include(__FILE__)
    ->include(__DIR__ . '/testo.php')
    ->cache(__DIR__ . '/runtime/php-cs-fixer.cache')
    ->build();
