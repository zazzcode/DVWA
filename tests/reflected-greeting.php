<?php
if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}

function greeting($input) {
    $_GET = $input;
    $html = '';
    require __DIR__ . '/../vulnerabilities/xss_r/source/low.php';
    return $html;
}
foreach ([
    [[], ''],
    [['name' => 'Ada'], '<pre>Hello Ada</pre>'],
    [['name' => ''], ''],
    [['name' => 'A & B <3'], '<pre>Hello A &amp; B &lt;3</pre>'],
    [['name' => ['Ada']], ''],
    [['name' => '0'], '<pre>Hello 0</pre>'],
    [['name' => 'Zoë'], '<pre>Hello Zoë</pre>']
] as $i => [$input, $expected]) {
    if (greeting($input) !== $expected) {
        fwrite(STDERR, "Greeting mismatch at case $i\n");
        exit(1);
    }
}
echo "7 checks passed\n";
