<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\File;

if (!function_exists ('___')) {
    function ___($key, array $replace = [])
    {
        $trans_slug = Str::slug($key, '_');

        if (Lang::has('lang.' . $trans_slug)) {

            return trans('lang.' . $trans_slug, $replace, app()->getLocale());
        }

        /* Add Language key to all files if not exist */
        $allLanguages = File::directories(base_path('lang'));
        foreach ($allLanguages as $language) {
            $filePath = $language . '/' . 'lang.php';

            if (File::exists($filePath)) {
                $translations = include $filePath;
            } else {
                $translations = [];
            }

            if (!array_key_exists($trans_slug, $translations)) {
                $translations[$trans_slug] = $key;
                File::put($filePath, "<?php\n\nreturn " . var_export($translations, true) . ";\n");
            }
        }

        foreach ($replace as $placeholder => $value) {
            $key = str_replace(':' . $placeholder, $value, $key);
        }

        return $key;
    }
}

if (!function_exists('encryptData')) {
    function encryptData($data)
    {
        $key = env('ENCRYPTION_KEY');
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
        $result = base64_encode($iv . $encrypted);
        return $result;
    }
}


if (!function_exists('decryptData')) {
    function decryptData($data)
    {
        $key = env('ENCRYPTION_KEY');
        $data = base64_decode($data);
        $iv = substr($data, 0, 16);
        $ciphertext = substr($data, 16);
        return openssl_decrypt($ciphertext, 'AES-256-CBC', $key, 0, $iv);
    }
}

if (!function_exists('getImageUrl')) {
    function getImageUrl($image)
    {
        if (filter_var($image, FILTER_VALIDATE_URL)) {
            return $image;
        }
        if (Str::contains($image, 'images/')) {
            $directory = 'storage/';
        } else {
            $directory = 'storage/images/';
        }
        return $image ? url(asset($directory . $image)) : null;
    }
}
if (!function_exists('setting')) {
    function setting($value, $default = null)
    {
        $settings = \App\Models\Setting::first();
        if ($settings && isset($settings->$value)) {
            return $settings->$value;
        }
        return $default;
    }
}

if (!function_exists('stripeConfig')) {
    function stripeConfig($key = null)
    {
        $settings = \App\Models\Setting::first();

        $config = [
            'sk' => $settings->stripe_secret_key ?? env('STRIPE_SECRET'),
            'pk' => $settings->stripe_public_key ?? env('STRIPE_KEY'),
            'redirect_url' => $settings->stripe_redirect_url ?? env('STRIPE_REDIRECT_URL', url('/redirect')),
            'cancel_url' => $settings->stripe_cancel_url ?? env('STRIPE_CANCEL_URL', url('/cancel')),
        ];

        return $key ? ($config[$key] ?? null) : $config;
    }
}
