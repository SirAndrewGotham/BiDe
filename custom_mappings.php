<?php

// BiDe (Bitrix Deobfuscator) - Custom Mappings
// GitHub: https://github.com/SirAndrewGotham/BiDe
// MANUALLY EDIT THIS FILE to add your own mappings
// This file is NEVER overwritten by the automated system
// Format: 'obfuscated_name' => 'clean_value'

declare(strict_types=1);

return [
    'metadata' => [
        'version' => '1.0',
        'description' => 'User-maintained custom mappings for BiDe (Bitrix Deobfuscator)',
        'github' => 'https://github.com/SirAndrewGotham/BiDe',
        'last_modified' => '2024-01-15', // User should update this
        'records' => 3 // User should update this count
    ],
    'mappings' => [
        // ADD YOUR CUSTOM MAPPINGS BELOW THIS LINE
        // Format: 'obfuscated_variable' => 'clean_value'

        // Example custom mappings:
        '_custom_var_1' => '$database',
        '_custom_var_2' => '$config',
        '____custom_123' => 'password',

        // You can also override automated mappings here
        // '_1334784963' => '$custom_string', // This would override the automated mapping

        // ADD YOUR CUSTOM MAPPINGS ABOVE THIS LINE
    ]
];
