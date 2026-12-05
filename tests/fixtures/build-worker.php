<?php
// Copyright © 2016-2026 Localzet Group. All rights reserved.
// SPDX-License-Identifier: AGPL-3.0-or-later

declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use Localzet\Packager\BuildCommand;
use Localzet\Packager\Manifest;

if (!isset($argv[1], $argv[2], $argv[3], $argv[4])) {
    fwrite(STDERR, "A manifest, ready marker, mode and output directory are required.\n");
    exit(2);
}

if ($argv[3] === 'assert-lock') {
    $outputDirectory = fopen($argv[4], 'r');
    if (!is_resource($outputDirectory)) {
        fwrite(STDERR, "Could not open the output directory to inspect its build lock.\n");
        exit(2);
    }

    $lockWasHeld = !@flock($outputDirectory, LOCK_SH | LOCK_NB);
    if (!$lockWasHeld) {
        @flock($outputDirectory, LOCK_UN);
        fclose($outputDirectory);
        fwrite(STDERR, "The first build did not hold an exclusive output directory lock.\n");
        exit(3);
    }

    fclose($outputDirectory);
}

file_put_contents($argv[2], "started\n", LOCK_EX);

try {
    (new BuildCommand())->run(Manifest::load($argv[1]));
    fwrite(STDOUT, "build complete\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception->getMessage() . "\n");
    exit(1);
}
