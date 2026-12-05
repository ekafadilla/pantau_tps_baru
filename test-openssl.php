<?php
echo "PHP: " . PHP_VERSION . PHP_EOL;
echo "EC CONSTANT: " . OPENSSL_KEYTYPE_EC . PHP_EOL;
echo "OPENSSL CONFIG: " . getenv('OPENSSL_CONF') . PHP_EOL;

$config = [
    'private_key_type' => OPENSSL_KEYTYPE_EC,
    'curve_name' => 'prime256v1',
];

$key = openssl_pkey_new($config);

var_dump($key);

while ($error = openssl_error_string()) {
    echo "OPENSSL ERROR: " . $error . PHP_EOL;
}
