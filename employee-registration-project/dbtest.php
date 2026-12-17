<?php
echo "DB_HOST: " . getenv("DB_HOST") . PHP_EOL;

$c = new mysqli(
    getenv("DB_HOST"),
    getenv("DB_USER"),
    getenv("DB_PASSWORD"),
    getenv("DB_NAME")
);

if ($c->connect_error) {
    echo "FAILED: " . $c->connect_error . PHP_EOL;
    exit(1);
}

echo "SUCCESS: Connected to Azure MySQL" . PHP_EOL;
?>
