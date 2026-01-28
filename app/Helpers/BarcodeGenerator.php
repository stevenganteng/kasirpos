<?php

namespace App\Helpers;

class BarcodeGenerator
{
    /**
     * Generate EAN-13 barcode image (scannable)
     * 
     * @param string $code 13-digit EAN-13 code
     * @param int $width Width of barcode image
     * @param int $height Height of barcode image
     * @return resource|false GD image resource
     */
    public static function generateEAN13($code, $width = 400, $height = 150)
    {
        // Validate code length
        if (strlen($code) != 13 || !ctype_digit($code)) {
            return false;
        }

        // Create image with true color, no antialiasing for crisp barcode
        $img = imagecreatetruecolor($width, $height);
        imageantialias($img, false);
        
        // Colors
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        
        // Fill background
        imagefill($img, 0, 0, $white);
        
        // EAN-13 encoding patterns (7 bars per digit)
        $patterns = [
            'A' => [
                0 => '0001101', 1 => '0011001', 2 => '0010011', 3 => '0111101', 4 => '0100011',
                5 => '0110001', 6 => '0101111', 7 => '0111011', 8 => '0110111', 9 => '0001011'
            ],
            'B' => [
                0 => '0100111', 1 => '0110011', 2 => '0011011', 3 => '0100001', 4 => '0011101',
                5 => '0111001', 6 => '0000101', 7 => '0010001', 8 => '0001001', 9 => '0010111'
            ],
            'C' => [
                0 => '1110010', 1 => '1100110', 2 => '1101100', 3 => '1000010', 4 => '1011100',
                5 => '1001110', 6 => '1010000', 7 => '1000100', 8 => '1001000', 9 => '1110100'
            ]
        ];
        
        // First digit determines left side pattern
        $firstDigit = (int)$code[0];
        $leftPatterns = [
            0 => ['A', 'A', 'A', 'A', 'A', 'A'],
            1 => ['A', 'A', 'B', 'A', 'B', 'B'],
            2 => ['A', 'A', 'B', 'B', 'A', 'B'],
            3 => ['A', 'A', 'B', 'B', 'B', 'A'],
            4 => ['A', 'B', 'A', 'A', 'B', 'B'],
            5 => ['A', 'B', 'B', 'A', 'A', 'B'],
            6 => ['A', 'B', 'B', 'B', 'A', 'A'],
            7 => ['A', 'B', 'A', 'B', 'A', 'B'],
            8 => ['A', 'B', 'A', 'B', 'B', 'A'],
            9 => ['A', 'B', 'B', 'A', 'B', 'A']
        ];
        
        $leftSidePattern = $leftPatterns[$firstDigit];
        
        // EAN-13 structure: 95 modules total
        // Left guard (3) + Left 6 digits (42) + Center guard (5) + Right 6 digits (42) + Right guard (3) = 95
        $moduleWidth = ($width - 40) / 95; // Leave 20px margin on each side
        $barHeight = $height - 35; // Leave space for text
        
        $x = 20; // Start position
        
        // Left guard: 101 (bar-space-bar)
        self::drawBar($img, $x, 0, $moduleWidth, $barHeight, $black);
        $x += $moduleWidth * 2;
        self::drawBar($img, $x, 0, $moduleWidth, $barHeight, $black);
        $x += $moduleWidth * 2;
        
        // Left side: 6 digits, each digit = 7 modules
        for ($i = 1; $i <= 6; $i++) {
            $digit = (int)$code[$i];
            $patternType = $leftSidePattern[$i - 1];
            $pattern = $patterns[$patternType][$digit];
            
            for ($j = 0; $j < 7; $j++) {
                if ($pattern[$j] == '1') {
                    self::drawBar($img, $x, 0, $moduleWidth, $barHeight, $black);
                }
                $x += $moduleWidth;
            }
        }
        
        // Center guard: 01010 (space-bar-space-bar-space)
        $x += $moduleWidth;
        self::drawBar($img, $x, 0, $moduleWidth, $barHeight, $black);
        $x += $moduleWidth * 2;
        self::drawBar($img, $x, 0, $moduleWidth, $barHeight, $black);
        $x += $moduleWidth * 2;
        
        // Right side: 6 digits, always pattern C
        for ($i = 7; $i <= 12; $i++) {
            $digit = (int)$code[$i];
            $pattern = $patterns['C'][$digit];
            
            for ($j = 0; $j < 7; $j++) {
                if ($pattern[$j] == '1') {
                    self::drawBar($img, $x, 0, $moduleWidth, $barHeight, $black);
                }
                $x += $moduleWidth;
            }
        }
        
        // Right guard: 101 (bar-space-bar)
        self::drawBar($img, $x, 0, $moduleWidth, $barHeight, $black);
        $x += $moduleWidth * 2;
        self::drawBar($img, $x, 0, $moduleWidth, $barHeight, $black);
        
        // Add text below barcode with proper spacing
        $textY = $barHeight + 8;
        $fontSize = 4;
        $charWidth = imagefontwidth($fontSize);
        $spacing = 1.15; // Spacing multiplier
        $totalTextWidth = ($charWidth * $spacing) * 13;
        $textX = ($width - $totalTextWidth) / 2;
        
        // Draw barcode number
        for ($i = 0; $i < 13; $i++) {
            imagestring($img, $fontSize, (int)($textX + ($i * $charWidth * $spacing)), $textY, $code[$i], $black);
        }
        
        return $img;
    }

    /**
     * Generate EAN-13 barcode as SVG string (tanpa GD)
     *
     * @param string $code 13-digit EAN-13 code
     * @param int $width Output width (px)
     * @param int $height Output height (px)
     * @return string|false SVG markup
     */
    public static function generateSvgEAN13(string $code, int $width = 400, int $height = 150)
    {
        if (strlen($code) !== 13 || !ctype_digit($code)) {
            return false;
        }

        // EAN-13 encoding patterns (7 bars per digit)
        $patterns = [
            'A' => [
                0 => '0001101', 1 => '0011001', 2 => '0010011', 3 => '0111101', 4 => '0100011',
                5 => '0110001', 6 => '0101111', 7 => '0111011', 8 => '0110111', 9 => '0001011'
            ],
            'B' => [
                0 => '0100111', 1 => '0110011', 2 => '0011011', 3 => '0100001', 4 => '0011101',
                5 => '0111001', 6 => '0000101', 7 => '0010001', 8 => '0001001', 9 => '0010111'
            ],
            'C' => [
                0 => '1110010', 1 => '1100110', 2 => '1101100', 3 => '1000010', 4 => '1011100',
                5 => '1001110', 6 => '1010000', 7 => '1000100', 8 => '1001000', 9 => '1110100'
            ]
        ];

        // First digit determines left side pattern
        $firstDigit = (int) $code[0];
        $leftPatterns = [
            0 => ['A', 'A', 'A', 'A', 'A', 'A'],
            1 => ['A', 'A', 'B', 'A', 'B', 'B'],
            2 => ['A', 'A', 'B', 'B', 'A', 'B'],
            3 => ['A', 'A', 'B', 'B', 'B', 'A'],
            4 => ['A', 'B', 'A', 'A', 'B', 'B'],
            5 => ['A', 'B', 'B', 'A', 'A', 'B'],
            6 => ['A', 'B', 'B', 'B', 'A', 'A'],
            7 => ['A', 'B', 'A', 'B', 'A', 'B'],
            8 => ['A', 'B', 'A', 'B', 'B', 'A'],
            9 => ['A', 'B', 'B', 'A', 'B', 'A']
        ];

        $leftSidePattern = $leftPatterns[$firstDigit];

        // Build full pattern string (95 modules total)
        $pattern = '';

        // Left guard: 101
        $pattern .= '101';

        // Left 6 digits
        for ($i = 1; $i <= 6; $i++) {
            $digit = (int) $code[$i];
            $patternType = $leftSidePattern[$i - 1];
            $pattern .= $patterns[$patternType][$digit];
        }

        // Center guard: 01010
        $pattern .= '01010';

        // Right 6 digits (pattern C)
        for ($i = 7; $i <= 12; $i++) {
            $digit = (int) $code[$i];
            $pattern .= $patterns['C'][$digit];
        }

        // Right guard: 101
        $pattern .= '101';

        $moduleCount = strlen($pattern); // 95

        // SVG dimensions & scaling
        $viewBoxWidth = $moduleCount;
        $viewBoxHeight = 60; // unit height, scalable via real $height
        $barHeight = 48;     // bars height within viewBox

        $moduleWidth = 1;    // 1 unit per module in viewBox coords

        $svgBars = [];
        $x = 0;
        for ($i = 0; $i < $moduleCount; $i++) {
            if ($pattern[$i] === '1') {
                $svgBars[] = "<rect x=\"{$x}\" y=\"0\" width=\"{$moduleWidth}\" height=\"{$barHeight}\" fill=\"black\" />";
            }
            $x += $moduleWidth;
        }

        // Build text (barcode number) as SVG text centered
        $encodedCode = htmlspecialchars($code, ENT_QUOTES, 'UTF-8');
        $textY = 56; // below bars

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg"
     width="{$width}" height="{$height}"
     viewBox="0 0 {$viewBoxWidth} {$viewBoxHeight}">
    <rect width="100%" height="100%" fill="white" />
    <!-- Bars -->
    {{BARS}}
    <!-- Text -->
    <text x="50%" y="{$textY}" font-family="monospace" font-size="6" text-anchor="middle">
        {$encodedCode}
    </text>
</svg>
SVG;

        $svg = str_replace('{{BARS}}', implode("\n    ", $svgBars), $svg);

        return $svg;
    }
    
    /**
     * Draw a bar on image (pixel-perfect)
     */
    private static function drawBar($img, $x, $y, $width, $height, $color)
    {
        $x1 = (int)round($x);
        $y1 = (int)round($y);
        $x2 = (int)round($x + $width);
        $y2 = (int)round($y + $height);
        
        imagefilledrectangle($img, $x1, $y1, $x2 - 1, $y2 - 1, $color);
    }
    
    /**
     * Generate barcode image and output as PNG
     */
    public static function outputPNG($code, $width = 400, $height = 150)
    {
        $img = self::generateEAN13($code, $width, $height);
        
        if ($img === false) {
            return false;
        }
        
        header('Content-Type: image/png');
        imagepng($img, null, 0); // No compression for crisp barcode
        imagedestroy($img);
        
        return true;
    }
    
    /**
     * Generate barcode image and save to file
     */
    public static function savePNG($code, $filepath, $width = 400, $height = 150)
    {
        $img = self::generateEAN13($code, $width, $height);
        
        if ($img === false) {
            return false;
        }
        
        imagepng($img, $filepath, 0); // No compression
        imagedestroy($img);
        
        return true;
    }

    /**
     * Generate Code128 barcode (supports alphanumeric)
     * 
     * @param string $code Alphanumeric code
     * @param int $width Width of barcode image
     * @param int $height Height of barcode image
     * @return resource|false GD image resource
     */
    public static function generateCode128($code, $width = 400, $height = 150)
    {
        if (empty($code)) {
            return false;
        }

        // Code128 character set B (supports alphanumeric)
        $code128B = [
            ' ' => '11011001100', '!' => '11001101100', '"' => '11001100110', '#' => '10010011000',
            '$' => '10010001100', '%' => '10001001100', '&' => '10011001000', "'" => '10011000100',
            '(' => '10001100100', ')' => '11001001000', '*' => '11001000100', '+' => '11000100100',
            ',' => '10110011100', '-' => '10011011100', '.' => '10011001110', '/' => '10111001100',
            '0' => '10011101100', '1' => '10011100110', '2' => '11001110010', '3' => '11001011100',
            '4' => '11001001110', '5' => '11011100100', '6' => '11001110100', '7' => '11101101110',
            '8' => '11101001100', '9' => '11100101100', ':' => '11100100110', ';' => '11101100100',
            '<' => '11100110100', '=' => '11100110010', '>' => '11011011000', '?' => '11011000110',
            '@' => '11000110110', 'A' => '10100011000', 'B' => '10001011000', 'C' => '10001000110',
            'D' => '10110001000', 'E' => '10001101000', 'F' => '10001100010', 'G' => '10010001110',
            'H' => '10110001110', 'I' => '10110001010', 'J' => '11100010110', 'K' => '11100010010',
            'L' => '11100001010', 'M' => '10110111000', 'N' => '10110001100', 'O' => '10001101100',
            'P' => '10111011000', 'Q' => '10111000100', 'R' => '10001110100', 'S' => '11101011000',
            'T' => '11101000100', 'U' => '11100010100', 'V' => '11100010000', 'W' => '10110110110',
            'X' => '10110110010', 'Y' => '11011010110', 'Z' => '11011010010', '[' => '11011001010',
            '\\' => '11010110110', ']' => '11010110010', '^' => '11010101010', '_' => '11001010110',
            '`' => '11001010010', 'a' => '11001001010', 'b' => '11010010110', 'c' => '11010010010',
            'd' => '11010001010', 'e' => '11001011010', 'f' => '11001010000', 'g' => '11000010110',
            'h' => '11000010010', 'i' => '11000001010', 'j' => '11010101100', 'k' => '11010100100',
            'l' => '11010010000', 'm' => '11001001000', 'n' => '11001000100', 'o' => '11000010000',
            'p' => '11000001000', 'q' => '11010111000', 'r' => '11010110000', 's' => '11010001100',
            't' => '11010000100', 'u' => '11001000010', 'v' => '11000011000', 'w' => '11000001100',
            'x' => '11000000100', 'y' => '11010110100', 'z' => '11010110000', '{' => '11010011000',
            '|' => '11010000110', '}' => '11001000000', '~' => '11000010010',
        ];

        // Start code B
        $pattern = '11010010000';
        
        // Calculate checksum
        $checksum = 104; // Start code B value
        
        // Encode each character
        $codeArray = str_split($code);
        $charIndex = 0;
        foreach ($codeArray as $char) {
            if (!isset($code128B[$char])) {
                // Skip invalid characters or replace with space
                $char = ' ';
            }
            $pattern .= $code128B[$char];
            $checksum += (array_search($char, array_keys($code128B)) + 32) * (++$charIndex);
        }
        
        // Add checksum character
        $checksum = $checksum % 103;
        $checksumChar = array_keys($code128B)[$checksum];
        $pattern .= $code128B[$checksumChar];
        
        // Stop code
        $pattern .= '1100011101011';
        
        // Create image
        $img = imagecreatetruecolor($width, $height);
        imageantialias($img, false);
        
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        
        imagefill($img, 0, 0, $white);
        
        // Calculate module width
        $moduleCount = strlen($pattern);
        $moduleWidth = ($width - 40) / $moduleCount;
        $barHeight = $height - 35;
        
        $x = 20;
        
        // Draw bars
        for ($i = 0; $i < $moduleCount; $i++) {
            if ($pattern[$i] == '1') {
                self::drawBar($img, $x, 0, $moduleWidth, $barHeight, $black);
            }
            $x += $moduleWidth;
        }
        
        // Add text below
        $textY = $barHeight + 8;
        $fontSize = 4;
        $textX = ($width - (imagefontwidth($fontSize) * strlen($code))) / 2;
        imagestring($img, $fontSize, (int)$textX, $textY, $code, $black);
        
        return $img;
    }

    /**
     * Generate barcode (auto-detect format: EAN-13 for numeric, Code128 for alphanumeric)
     */
    public static function generate($code, $width = 400, $height = 150)
    {
        // If numeric and 13 digits, use EAN-13
        if (ctype_digit($code) && strlen($code) == 13) {
            return self::generateEAN13($code, $width, $height);
        }
        
        // Otherwise use Code128 (supports alphanumeric)
        return self::generateCode128($code, $width, $height);
    }
}
