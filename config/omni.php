<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function omniConfig(): array {
    return [
        'endpoint' => 'https://omni.ib-center.com/v1/chat/completions',
        'api_key'  => envVal('OMNI_API_KEY', ''),
        'model'    => envVal('OMNI_MODEL', ''),
        'timeout'  => 12,
    ];
}