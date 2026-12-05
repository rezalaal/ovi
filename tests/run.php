<?php

require __DIR__ . '/../vendor/autoload.php';


$GLOBALS['__passed'] = 0;
$GLOBALS['__failed'] = 0;

function test(string $name, callable $fn) 
{
    try{
        $fn();
        echo "OK {$name} ".PHP_EOL;
        $GLOBALS['__passed']++;
    }catch(Throwable $e) {
        echo "Failed: {$name}".PHP_EOL;
        echo "       ". $e->getMessage().PHP_EOL;
        $GLOBALS['__failed']++;
    }
}

function assert_same(mixed $excepted, mixed $actual, string $message = '')
{
    if($excepted !== $actual) {
        throw new AssertionError(sprintf('%s - expected: %s | actual: %s', $message !== '' ? $message : 'NotEqual', var_export($excepted, true), var_export($actual)));
    }
}


function assert_throws(callable $fn, string $exceptionClass, $message = '')
{
    try {
        $fn();
    }catch(Throwable $e) {
        if($e instanceof $exceptionClass) {
            return;
        }
        throw new AssertionError(sprintf('%s - except %s but get %s', $message !== '' ? $message : 'Invalid Exception', $exceptionClass, get_class($e)));
        
    }

    throw new AssertionError(sprintf('%s - Expected %s but do not occurred any error', $message !== '' ? $message : 'No error', $exceptionClass));
}

echo str_repeat('_', 46).PHP_EOL;
require __DIR__ . '/domain_money_test.php';
require __DIR__ . '/domain_timeslot_test.php';
echo str_repeat('_', 46).PHP_EOL;
printf("result: %d success | %d failed".PHP_EOL, $GLOBALS['__passed'], $GLOBALS['__failed']);