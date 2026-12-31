<?php
/**
 * Ends with an error unless exactly the named tests failed, each by an assertion, and the others passed.
 * Usage: php failed-tests.php <junit file> <test>...
 */
$failed = [];
$number = 0;
foreach (simplexml_load_file($argv[1])->xpath('//testcase') as $test) {
    ++$number;
    if (isset($test->error)) {
        fwrite(STDERR, "Error, not a failed assertion: {$test['name']}\n{$test->error}\n");
        exit(1);
    }
    if (isset($test->failure)) {
        $failed[] = (string) $test['name'];
    }
}
$expected = array_slice($argv, 2);
sort($failed);
sort($expected);
printf("%d tests, %d failed: %s\n", $number, count($failed), implode(', ', $failed));
exit($failed === $expected && $number > count($failed) ? 0 : 1);
