<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SeoSetting extends Model
{
    protected $fillable = [
        'page_key', 'page_name', 'meta_title', 'meta_description', 'meta_keywords',
        'og_image', 'canonical_url', 'robots', 'schema_json',
    ];

    /**
     * SEO data for a page key, with safe fallbacks so the public site
     * still renders before migrations/seeders have been run.
     */
    public static function forPage(string $key, array $fallback = []): array
    {
        $defaults = [
            'meta_title'       => config('site.name') . ' | Women De-Addiction & Rehabilitation Centre in Erode',
            'meta_description' => config('site.description'),
            'meta_keywords'    => config('site.keywords'),
            'og_image'         => 'images/logo.png',
            'canonical_url'    => null,
            'robots'           => 'index, follow',
            'schema_json'      => null,
        ];

        $row = null;
        try {
            if (Schema::hasTable('seo_settings')) {
                $row = static::where('page_key', $key)->first();
            }
        } catch (\Throwable $e) {
            $row = null;
        }

        $data = array_merge($defaults, $fallback);
        if ($row) {
            foreach (array_keys($defaults) as $field) {
                if (filled($row->{$field})) {
                    $data[$field] = $row->{$field};
                }
            }
        }

        return $data;
    }
}
