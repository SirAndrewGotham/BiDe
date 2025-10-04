# BiDe Examples

This directory contains example files to demonstrate BiDe's deobfuscation capabilities.

## File Structure

examples/  
├── obfuscated/  
│ ├── example1_obfuscated.php # Sample obfuscated file 1  
│ └── example2_obfuscated.php # Sample obfuscated file 2  
├── deobfuscated/  
│ ├── example1_deobfuscated.php # Deobfuscated result 1  
│ └── example2_deobfuscated.php # Deobfuscated result 2  
└── configs/  
├── custom_mappings.example.php # Example custom mappings  
└── targets.example.txt # Example targets file

## Usage Examples

1. **Basic Deobfuscation**:
   ```bash
   cd examples/obfuscated
   php ../../BiDe.php
   ```
2. **With Custom Mappings**:
    ```bash
   cp configs/custom_mappings.example.php ../custom_mappings.php
   php ../../BiDe.php
   ```

## Sample Obfuscated Code

The example files demonstrate common obfuscation techniques:

- Base64 encoded strings
- Global array lookups
- Dynamic function calls
- String concatenation
- Mathematical obfuscation

## Expected Results

After deobfuscation, you should see:

- Readable variable and function names
- Removed unnecessary code blocks
- Properly formatted PHP code
- Preserved original functionality
