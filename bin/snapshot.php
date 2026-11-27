<?php

// Prints the API's public surface (tests/ApiSnapshot.php): php bin/snapshot.php > api.txt
declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

echo SchoolOs\ModuleApi\Tests\ApiSnapshot::generate((string) realpath(__DIR__.'/../src'));
