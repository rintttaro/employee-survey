<?php

$params = [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
];

$localParamsFile = __DIR__ . '/params-local.php';

if (file_exists($localParamsFile)) {
    $params = array_merge($params, require $localParamsFile);
}

return $params;
