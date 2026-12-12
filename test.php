<?php

$autoloadFolder = __DIR__;
while (!is_file($autoloadFolder . '/vendor/autoload.php')) {
    $parentFolder = dirname($autoloadFolder);
    if ($parentFolder === $autoloadFolder) {
        fwrite(STDERR, "Install test dependencies with Composer first.\n");
        exit(2);
    }
    $autoloadFolder = $parentFolder;
}
require_once $autoloadFolder . '/vendor/autoload.php';
$exitCode = 0;
try {
    $xml = simplexml_load_file(__DIR__ . '/tests_config/unit-tests.xml');
    $fixture = new Test\Lucinda\SQL\Support\DatabaseFixture(
        new Lucinda\SQL\DataSource($xml->sql->server)
    );
    $fixture->validate();
    new Lucinda\UnitTest\ConsoleController(
        "tests_config/unit-tests.xml",
        "local",
        ($argv[1] ?? null)
    );
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
    echo "TRACE: " . $e->getTraceAsString();
    $exitCode = 1;
}
exit($exitCode);
