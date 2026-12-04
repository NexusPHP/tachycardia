--TEST--
Test using the NoTimeLimit attribute
--FILE--
<?php

declare(strict_types=1);

$old = getenv('GITHUB_ACTIONS');
putenv('GITHUB_ACTIONS');

$_SERVER['argv'][] = 'tests/end-to-end/no-time-limit/AttributesTest.php';
$_SERVER['argv'][] = '--no-coverage';
$_SERVER['argv'][] = '--colors=never';

require_once __DIR__.'/../../../vendor/autoload.php';
(new PHPUnit\TextUI\Application)->run($_SERVER['argv']);

putenv("GITHUB_ACTIONS={$old}");
--EXPECTF--
PHPUnit %s by Sebastian Bergmann and contributors.

Runtime: %s
Configuration: %s
Random Seed:   %s

..                                                                  2 / 2 (100%)

Nexus\PHPUnit\Tachycardia\TachycardiaExtension identified this sole slow test:
⚠  Took %s from %s limit to run Nexus\\PHPUnit\\Tachycardia\\Tests\\EndToEnd\\NoTimeLimit\\AttributesTest::testSlowTestUsesClassTimeLimit

Slow tests: Time: %s (%f%%)

Time: %s, Memory: %s MB

OK (2 tests, 0 assertions)
