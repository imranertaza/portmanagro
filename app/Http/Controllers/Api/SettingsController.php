<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Mail\OrderMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * API Controller for managing global application settings.
 *
 * Settings are stored in the `settings` table as key-value pairs.
 * Supports updating text values, file uploads (logos, images), and
 * selective modification of .env values for reCAPTCHA configuration.
 */
class SettingsController extends Controller
{
    /**
     * Retrieve all application settings.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        return ApiResponse::success(Setting::all(), 'Settings retrieved successfully');
    }

    /**
     * Update one or more application settings.
     *
     * Handles text fields, file uploads, and special .env updates
     * for reCAPTCHA-related keys.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            // Store Info
            'address'             => 'sometimes|nullable|string|max:255',
            'email'               => 'sometimes|nullable|email|max:155',
            'phone'               => 'sometimes|nullable|string|max:50',
            'phone_2'             => 'sometimes|nullable|string|max:50',
            'phone_3'             => 'sometimes|nullable|string|max:50',
            'state'               => 'sometimes|nullable|string|max:50',

            // File Uploads
            'store_logo'          => 'sometimes|nullable|image|mimes:png,jpg,jpeg,svg,webp|max:4096',
            'store_icon'          => 'sometimes|nullable|image|mimes:png,jpg,jpeg,ico,webp|max:2048',
            'footer_logo'         => 'sometimes|nullable|image|mimes:png,jpg,jpeg,svg,webp|max:4096',
            'breadcrumb'          => 'sometimes|nullable|image|mimes:png,jpg,jpeg,svg,webp|max:4096',
            'og_image'            => 'sometimes|nullable|image|mimes:png,jpg,jpeg,svg,webp|max:5120',
            'twitter_image'       => 'sometimes|nullable|image|mimes:png,jpg,jpeg,webp|max:5120',

            // Mail Settings
            'mail_protocol'       => 'sometimes|nullable|in:smtp,mail,sendmail',
            'mail_address'        => 'sometimes|nullable|email|max:155',
            'send_from'           => 'sometimes|nullable|email|max:155',
            'smtp_host'           => 'sometimes|nullable|string|max:155',
            'smtp_username'       => 'sometimes|nullable|string|max:155',
            'smtp_password'       => 'sometimes|nullable|string|max:255',
            'smtp_port'           => 'sometimes|nullable|numeric|between:1,65535',
            'smtp_timeout'        => 'sometimes|nullable|numeric|between:1,300',
            'smtp_crypto'         => 'sometimes|nullable|in:ssl,tls,""',

            // Social Links
            'fb_url'              => 'sometimes|nullable|string|max:255',
            'twitter_url'         => 'sometimes|nullable|string|max:255',
            'linkedin_url'        => 'sometimes|nullable|string|max:255',
            'instagram_url'       => 'sometimes|nullable|string|max:255',

            // Mobile App Store Links & Images
            'google_play_url'         => 'sometimes|nullable|string|max:255',
            'app_store_url'           => 'sometimes|nullable|string|max:255',
            'google_play_image'       => 'sometimes|nullable|image|mimes:png,jpg,jpeg,svg,webp|max:4096',
            'app_store_image'         => 'sometimes|nullable|image|mimes:png,jpg,jpeg,svg,webp|max:4096',
            'show_app_download_links' => 'sometimes|in:0,1',

            // SEO & Meta
            'meta_title'          => 'sometimes|nullable|string|max:155',
            'meta_keyword'        => 'sometimes|nullable|string|max:255',
            'meta_description'    => 'sometimes|nullable|string|max:500',
            'meta_author'         => 'sometimes|nullable|string|max:155',
            'meta_news_keywords'  => 'sometimes|nullable|string|max:255',

            // Open Graph
            'og_type'             => 'sometimes|nullable|string|max:50',
            'og_title'            => 'sometimes|nullable|string|max:255',
            'og_description'      => 'sometimes|nullable|string|max:500',
            'og_image_width'      => 'sometimes|nullable|numeric',
            'og_image_height'     => 'sometimes|nullable|numeric',

            // Twitter Card
            'twitter_card'        => 'sometimes|nullable|string|max:50',
            'twitter_title'       => 'sometimes|nullable|string|max:255',
            'twitter_description' => 'sometimes|nullable|string|max:500',
            'twitter_domain'      => 'sometimes|nullable|url|max:255',

            // Brand
            'brand_name'          => 'sometimes|nullable|string|max:255',
            'footer_description'  => 'sometimes|nullable|string|max:1000',

            // Storefront Appearance
            'show_category_features_globally' => 'sometimes|in:0,1',
            'popular_searches'                => 'sometimes|nullable|string|max:1000',

            // reCAPTCHA (these will update .env)
            'use_recaptcha'       => 'sometimes|in:0,1',
            'nocaptcha_sitekey'   => 'sometimes|nullable|string|max:255',
            'nocaptcha_secret'    => 'sometimes|nullable|string|max:255',
        ]);

        $removableImages = [
            'remove_store_logo' => 'store_logo',
            'remove_footer_logo' => 'footer_logo',
            'remove_store_icon' => 'store_icon',
            'remove_breadcrumb' => 'breadcrumb',
            'remove_og_image' => 'og_image',
            'remove_twitter_image' => 'twitter_image',
            'remove_google_play_image' => 'google_play_image',
            'remove_app_store_image' => 'app_store_image',
        ];

        $updated = [];

        // Handle image removals if requested and no replacement file was uploaded
        foreach ($removableImages as $removeKey => $fieldName) {
            if ($request->input($removeKey) == 1 && !$request->hasFile($fieldName)) {
                $setting = Setting::where('label', $fieldName)->first();
                if ($setting && $setting->value) {
                    if (Storage::disk('public')->exists($setting->value)) {
                        Storage::disk('public')->delete($setting->value);
                    }
                    $setting->value = '';
                    $setting->updatedBy = Auth::id() ?? ($setting->updatedBy ?: 1);
                    $setting->save();
                    $updated[$fieldName] = '';
                }
            }
        }

        $envKeys = ['use_recaptcha', 'nocaptcha_sitekey', 'nocaptcha_secret'];

        foreach ($validated as $label => $value) {
            if (in_array($label, $envKeys)) {
                $envKey = strtoupper($label);
                $current = env($envKey);

                $normalizedValue = $value === '1' || $value === 1 || $value === true ? 'true' : 'false';

                if ((string) $current !== $normalizedValue && !in_array($label, ['nocaptcha_sitekey', 'nocaptcha_secret'])) {
                    $this->setEnvValue($envKey, $normalizedValue);
                } elseif ($label !== 'use_recaptcha' && $current !== $value) {
                    $this->setEnvValue($envKey, $value);
                }

                $updated[$label] = $value;
                continue;
            }

            $setting = Setting::firstOrCreate(
                ['label' => $label],
                [
                    'title'     => ucwords(str_replace('_', ' ', $label)),
                    'value'     => '',
                    'createdBy' => Auth::id() ?? 1,
                    'updatedBy' => Auth::id() ?? 1,
                ]
            );

            if ($request->hasFile($label)) {
                $file = $request->file($label);

                // Delete old file
                if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                    Storage::disk('public')->delete($setting->value);

                    // Clean up empty directory
                    $dir = dirname($setting->value);
                    if (empty(Storage::disk('public')->files($dir))) {
                        Storage::disk('public')->deleteDirectory($dir);
                    }
                }

                // Build unique filename and folder path
                $filename = $label . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs("settings/{$label}", $filename, 'public');

                $newValue = $path;
            } else {
                $newValue = $value;
            }

            $setting->value     = $newValue;
            $setting->updatedBy = Auth::id() ?? ($setting->updatedBy ?: 1);
            $setting->save();

            $updated[$label] = $newValue;
        }

        return ApiResponse::success($updated, 'Settings updated successfully');
    }


    /**
     * Update a specific key in the .env file.
     *
     * @param string $key
     * @param string $value
     * @return void
     */
    private function setEnvValue($key, $value)
    {
        $envPath = base_path('.env');
        $content = file_get_contents($envPath);

        $pattern = "/^{$key}=.*/m";

        if (preg_match($pattern, $content)) {
            // Replace existing
            $content = preg_replace($pattern, "{$key}={$value}", $content);
        } else {
            // Append new
            $content .= "\n{$key}={$value}";
        }

        file_put_contents($envPath, $content);
    }

    /**
     * Retrieve current reCAPTCHA security settings from config.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSecuritySettings()
    {
        return response()->json([
            'use_recaptcha'     => config('services.use_recaptcha'),
            'nocaptcha_sitekey' => config('services.sitekey'),
            'nocaptcha_secret'  => config('services.secret'),
        ]);
    }

    /**
     * Send a diagnostic test email using the currently configured SMTP settings.
     *
     * @param Request $request
     * @param OrderMailService $mailService
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendTestEmail(Request $request, OrderMailService $mailService)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:155',
            'type'  => 'nullable|string|in:placed,status,raw',
        ]);

        $res = $mailService->sendTestEmail($validated['email'], $validated['type'] ?? 'placed');

        if ($res['success']) {
            return ApiResponse::success($res, $res['message']);
        }

        return ApiResponse::error($res['message'], 400, $res);
    }
}
