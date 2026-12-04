<?php
// Copyright © 2016-2026 Localzet Group. All rights reserved.
// SPDX-License-Identifier: AGPL-3.0-or-later

declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use Localzet\Packager\BuildCommand;
use Localzet\Packager\Manifest;

if (!isset($argv[1], $argv[2])) {
    fwrite(STDERR, "A manifest and ready marker are required.\n");
    exit(2);
}

file_put_contents($argv[2], "started\n", LOCK_EX);

try {
    (new BuildCommand())->run(Manifest::load($argv[1]));
    fwrite(STDOUT, "build complete\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception->getMessage() . "\n");
    exit(1);
}
