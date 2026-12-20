<?php /** @noinspection PhpUnhandledExceptionInspection */

require __DIR__ . '/../vendor/autoload.php';

use Jawira\MiniGetopt\MiniGetopt;

// Setup
$mg = new MiniGetopt();
$mg->addRequired('f', 'format', 'Format to export', 'png|gif|svg');
$mg->addOptional('r', 'retry', 'Retry on error', 'count');
$mg->addOptional('q', '', 'Quiet mode', 'yes|no');
$mg->addNoValue('v', 'verbose', 'Display verbose messages');
$mg->addNoValue('', 'version', 'Show version');

// Calling getOption function for every option
echo 'format: ' . var_export($mg->getOption('f', 'format'), true) . PHP_EOL;
echo 'retry: ' . var_export($mg->getOption('r', 'retry'), true) . PHP_EOL;
echo 'q: ' . var_export($mg->getOption('q', ''), true) . PHP_EOL;
echo 'verbose: ' . var_export($mg->getOption('v', 'verbose'), true) . PHP_EOL;
echo 'version: ' . var_export($mg->getOption('', 'version'), true) . PHP_EOL;
