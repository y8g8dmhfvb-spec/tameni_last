<?php

/**
 * CI guard: fail unless a JUnit report shows that tests actually ran.
 *
 * Usage: php scripts/ci/assert-junit-ran.php <junit.xml> <min-tests>
 *
 * Fails when the report is missing or unreadable, ran fewer than <min-tests>
 * tests, or has any skipped, failed or errored test. Used to make sure the
 * MySQL integration tests and the SSE-behind-proxy browser tests were not
 * silently skipped for lack of a database or server.
 */

[$script, $file, $min] = $argv + [null, null, '1'];
$min = (int) $min;

if ($file === null || !is_file($file)) {
    fwrite(STDERR, "❌ JUnit report not found: {$file}\n");
    exit(1);
}

$xml = @simplexml_load_file($file);
if ($xml === false) {
    fwrite(STDERR, "❌ JUnit report is not valid XML: {$file}\n");
    exit(1);
}

// The root <testsuites> may lack totals; sum the top-level <testsuite> elements.
$suites = $xml->getName() === 'testsuite' ? [$xml] : iterator_to_array($xml->testsuite, false);
$totals = ['tests' => 0, 'skipped' => 0, 'failures' => 0, 'errors' => 0];
foreach ($suites as $suite) {
    foreach ($totals as $key => $_) {
        $totals[$key] += (int) $suite[$key];
    }
}

// Names of skipped tests and the reason, so the log says why.
$skippedTests = [];
foreach ($xml->xpath('//testcase[skipped]') ?: [] as $case) {
    $reason = trim((string) ($case->skipped['message'] ?? $case->skipped));
    $skippedTests[] = "{$case['class']}::{$case['name']}" . ($reason !== '' ? " — {$reason}" : '');
}

printf("tests=%d skipped=%d failures=%d errors=%d (required: >= %d run, 0 skipped)\n",
    $totals['tests'], $totals['skipped'], $totals['failures'], $totals['errors'], $min);

$problems = [];
if ($totals['tests'] < $min) {
    $problems[] = "only {$totals['tests']} test(s) ran, expected at least {$min}";
}
if ($totals['skipped'] > 0 || $skippedTests !== []) {
    $problems[] = "skipped:\n  - " . implode("\n  - ", $skippedTests ?: ["{$totals['skipped']} test(s)"]);
}
if ($totals['failures'] + $totals['errors'] > 0) {
    $problems[] = "{$totals['failures']} failure(s), {$totals['errors']} error(s)";
}

if ($problems !== []) {
    fwrite(STDERR, "❌ Tests in {$file} did not run cleanly:\n" . implode("\n", $problems) . "\n");
    exit(1);
}

echo "✅ All {$totals['tests']} tests ran; none skipped.\n";
