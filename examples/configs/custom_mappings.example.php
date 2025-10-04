<?php

// BiDe (Bitrix Deobfuscator) - Custom Mappings Example
// GitHub: https://github.com/SirAndrewGotham/BiDe
// Copy this file to ../custom_mappings.php to use these mappings

declare(strict_types=1);

return [
    'metadata' => [
        'version' => '1.0',
        'description' => 'Example custom mappings for BiDe',
        'github' => 'https://github.com/SirAndrewGotham/BiDe',
        'last_modified' => '2024-01-15',
        'records' => 4
    ],
    'mappings' => [
        // Common obfuscated variable patterns
        '____malicious_code' => '$clean_code',
        '____payload' => '$data',
        '____decoder' => 'decode_function',
        '____config' => '$configuration',

        // Add your specific mappings here based on your analysis
        // '_1334784963' => '$encoded_string', // Example override
    ]
];
