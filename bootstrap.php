<?php declare(strict_types=1);

// Composer autoload provides PSR-4 for both Romeldev\Fhir\ (runtime) and
// Tests\Romeldev\Fhir\ (autoload-dev). It also includes the Php74NamedArgs
// helper and any vendor packages (psr/log, composer/semver, phpunit).
require __DIR__ . '/vendor/autoload.php';

// The generated library ships its own classmap autoloader at the root of the
// runtime tree. It self-registers via spl_autoload_register on require.
// Requiring it is belt-and-suspenders alongside Composer PSR-4 — keeps the
// behaviour identical to running tests in the upstream php-fhir project.
require __DIR__ . '/src/Romeldev/Fhir/Autoloader.php';
require __DIR__ . '/tests/Tests/Romeldev/Fhir/TestAutoloader.php';
