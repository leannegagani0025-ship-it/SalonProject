<?php
/** Load public salon details saved by Admin > Settings. */
if (!function_exists('salonSettings')) {
    function salonSettings(): array {
        static $settings = null;
        if ($settings !== null) return $settings;
        $defaults = [
            'name' => 'Salon Project',
            'phone' => '0954-396-9288',
            'email' => 'info@salonproject.com',
            'address' => 'MC Arthur Highway, in front of SM Valenzuela',
            'opening' => '10:00 AM',
            'closing' => '07:00 PM'
        ];
        $file = __DIR__ . '/data/salon-settings.json';
        $saved = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
        $settings = array_merge($defaults, is_array($saved) ? $saved : []);
        return $settings;
    }
}
if (!function_exists('salonSetting')) {
    function salonSetting(string $key, string $fallback = ''): string {
        $settings = salonSettings();
        return (string)($settings[$key] ?? $fallback);
    }
}
