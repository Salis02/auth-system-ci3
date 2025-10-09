<?php
if (!function_exists('env')) {
    function env($key, $default = null)
    {
        static $vars = null;

        if ($vars === null) {
            $path = FCPATH . '.env'; // sesuaikan jika CI-mu tidak di root
            if (file_exists($path)) {
                $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    if (strpos(trim($line), '#') === 0) continue;
                    [$name, $value] = array_map('trim', explode('=', $line, 2));
                    $vars[$name] = trim($value, "\"'");
                }
            }
        }

        return $vars[$key] ?? $default;
    }
}
