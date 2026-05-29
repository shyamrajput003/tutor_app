<?php

use Illuminate\Support\Str;

if (!function_exists('lead_captcha_font_path')) {
    function lead_captcha_font_path(): ?string
    {
        $candidates = [
            public_path('assets/frontend/fonts/captcha.ttf'),
            resource_path('fonts/captcha.ttf'),
            'C:\\Windows\\Fonts\\arialbd.ttf',
            'C:\\Windows\\Fonts\\arial.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
        ];

        foreach ($candidates as $path) {
            if (is_string($path) && is_readable($path)) {
                return $path;
            }
        }

        return null;
    }
}

if (!function_exists('generate_lead_captcha_code')) {
    function generate_lead_captcha_code(int $length = 5): string
    {
        $characters = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return $code;
    }
}

if (!function_exists('render_lead_captcha_image')) {
    /**
     * Render a noisy image captcha similar to classic text CAPTCHAs.
     */
    function render_lead_captcha_image(string $code): string
    {
        if (!function_exists('imagecreatetruecolor')) {
            throw new \RuntimeException('GD extension is required for captcha images.');
        }

        $width = 160;
        $height = 56;
        $image = imagecreatetruecolor($width, $height);

        $background = imagecolorallocate($image, 232, 240, 248);
        imagefilledrectangle($image, 0, 0, $width, $height, $background);

        // Light noise dots
        for ($i = 0; $i < 180; $i++) {
            $dot = imagecolorallocate($image, random_int(120, 200), random_int(120, 200), random_int(120, 200));
            imagesetpixel($image, random_int(0, $width - 1), random_int(0, $height - 1), $dot);
        }

        // Darker blotches
        for ($i = 0; $i < 12; $i++) {
            $blotch = imagecolorallocate($image, random_int(20, 80), random_int(20, 80), random_int(20, 80));
            imagefilledellipse(
                $image,
                random_int(0, $width),
                random_int(0, $height),
                random_int(2, 8),
                random_int(2, 8),
                $blotch
            );
        }

        $fontPath = lead_captcha_font_path();
        $chars = str_split($code);
        $x = 14;

        foreach ($chars as $index => $char) {
            $textColor = imagecolorallocate($image, random_int(0, 35), random_int(0, 35), random_int(0, 35));
            $y = random_int(34, 42);
            $angle = random_int(-18, 18);

            if ($fontPath) {
                imagettftext($image, random_int(22, 26), $angle, $x, $y, $textColor, $fontPath, $char);
                $x += random_int(24, 30);
            } else {
                $y = random_int(14, 22);
                imagestring($image, 5, $x, $y, $char, $textColor);
                $x += 22;
            }
        }

        // Strike-through line
        $lineColor = imagecolorallocate($image, random_int(10, 60), random_int(10, 60), random_int(10, 60));
        imagesetthickness($image, 2);
        imageline($image, 4, (int) ($height / 2), $width - 4, (int) ($height / 2) + random_int(-4, 4), $lineColor);

        // Extra noise on top
        for ($i = 0; $i < 80; $i++) {
            $dot = imagecolorallocate($image, random_int(0, 120), random_int(0, 120), random_int(0, 120));
            imagesetpixel($image, random_int(0, $width - 1), random_int(0, $height - 1), $dot);
        }

        ob_start();
        imagepng($image);
        $binary = (string) ob_get_clean();
        imagedestroy($image);

        return $binary;
    }
}

if (!function_exists('lead_captcha_image_url')) {
    function lead_captcha_image_url(string $key): string
    {
        return route('lead.captcha.image', [
            'key' => $key,
            't' => (string) time(),
        ]);
    }
}

if (!function_exists('generate_lead_captcha')) {
    /**
     * Generate an image captcha and store the answer in session.
     *
     * @return array{key: string, image_url: string}
     */
    function generate_lead_captcha(bool $forceRefresh = true): array
    {
        if (
            !$forceRefresh
            && session()->has('lead_captcha_answer')
            && session()->has('lead_captcha_key')
        ) {
            $key = (string) session('lead_captcha_key');

            return [
                'key' => $key,
                'image_url' => lead_captcha_image_url($key),
            ];
        }

        $code = generate_lead_captcha_code();
        $key = Str::random(32);

        session([
            'lead_captcha_answer' => $code,
            'lead_captcha_key' => $key,
        ]);

        return [
            'key' => $key,
            'image_url' => lead_captcha_image_url($key),
        ];
    }
}

if (!function_exists('get_lead_captcha')) {
    /**
     * Return the active captcha or create one (shared across forms on the same page).
     *
     * @return array{key: string, image_url: string}
     */
    function get_lead_captcha(): array
    {
        return generate_lead_captcha(false);
    }
}

if (!function_exists('validate_lead_captcha')) {
    /**
     * Validate captcha answer against session. Clears captcha after each attempt.
     */
    function validate_lead_captcha(?string $answer, ?string $key): bool
    {
        $storedAnswer = session('lead_captcha_answer');
        $storedKey = session('lead_captcha_key');

        clear_lead_captcha();

        if ($answer === null || trim($answer) === '' || $key === null || $key === '') {
            return false;
        }

        if ($storedAnswer === null || $storedKey === null) {
            return false;
        }

        if (!hash_equals((string) $storedKey, (string) $key)) {
            return false;
        }

        return strtoupper(preg_replace('/\s+/', '', $answer)) === strtoupper((string) $storedAnswer);
    }
}

if (!function_exists('clear_lead_captcha')) {
    function clear_lead_captcha(): void
    {
        session()->forget([
            'lead_captcha_answer',
            'lead_captcha_key',
        ]);
    }
}
