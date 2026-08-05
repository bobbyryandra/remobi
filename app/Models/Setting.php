<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type', 'label'];

    /**
     * Get a setting value by group.key notation.
     * Example: Setting::get('company.nama_perusahaan')
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $cacheKey = "setting:{$key}";

        return Cache::rememberForever($cacheKey, function () use ($key, $default) {
            [$group, $name] = explode('.', $key, 2);
            $setting = static::where('group', $group)->where('key', $name)->first();
            return $setting ? self::castValue($setting->value, $setting->type) : $default;
        });
    }

    /**
     * Set a setting value.
     */
    static function set(string $key, mixed $value): void
    {
        [$group, $name] = explode('.', $key, 2);
        $setting = static::updateOrCreate(
            ['group' => $group, 'key' => $name],
            ['value' => $value]
        );
        Cache::forget("setting:{$key}");
    }

    /**
     * Get all settings in a group as key => value.
     */
    public static function getGroup(string $group): array
    {
        $settings = static::where('group', $group)->get();
        $result = [];
        foreach ($settings as $s) {
            $result[$s->key] = self::castValue($s->value, $s->type);
        }
        return $result;
    }

    private static function castValue(?string $value, string $type): mixed
    {
        if ($value === null) return null;
        return match ($type) {
            'number'  => (float) $value,
            'boolean' => in_array($value, ['1', 'true', 'on', 'yes'], true),
            'json'    => json_decode($value, true),
            default   => $value,
        };
    }
}
