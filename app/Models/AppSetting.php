<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

class AppSetting extends Model
{
    protected $table = 'app_settings';

    protected $fillable = [
        'app_name',
        'sidebar_color',
        'font_accent',
    ];

    public const DEFAULTS = [
        'app_name' => 'KasApp',
        'sidebar_color' => '#212529',
        'font_accent' => 'System Default',
    ];

    public const AVAILABLE_FONTS = [
        'System Default' => [
            'label' => 'System Default',
            'css' => "system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif",
            'google' => null,
        ],
        'Inter' => [
            'label' => 'Inter',
            'css' => "'Inter', sans-serif",
            'google' => 'Inter:wght@400;500;600;700',
        ],
        'Poppins' => [
            'label' => 'Poppins',
            'css' => "'Poppins', sans-serif",
            'google' => 'Poppins:wght@400;500;600;700',
        ],
        'Plus Jakarta Sans' => [
            'label' => 'Plus Jakarta Sans',
            'css' => "'Plus Jakarta Sans', sans-serif",
            'google' => 'Plus+Jakarta+Sans:wght@400;500;600;700',
        ],
        'Nunito' => [
            'label' => 'Nunito',
            'css' => "'Nunito', sans-serif",
            'google' => 'Nunito:wght@400;600;700',
        ],
        'Montserrat' => [
            'label' => 'Montserrat',
            'css' => "'Montserrat', sans-serif",
            'google' => 'Montserrat:wght@400;600;700',
        ],
        'Lora' => [
            'label' => 'Lora (Serif)',
            'css' => "'Lora', serif",
            'google' => 'Lora:wght@400;600;700',
        ],
        'JetBrains Mono' => [
            'label' => 'JetBrains Mono (Monospace)',
            'css' => "'JetBrains Mono', monospace",
            'google' => 'JetBrains+Mono:wght@400;600;700',
        ],
    ];

    public const SIDEBAR_PRESETS = [
        '#212529' => 'Dark (Default)',
        '#1e293b' => 'Slate Navy',
        '#312e81' => 'Indigo',
        '#064e3b' => 'Emerald',
        '#7f1d1d' => 'Maroon',
        '#1f2937' => 'Charcoal',
        '#0f172a' => 'Midnight',
        '#f8f9fa' => 'Light',
    ];

    protected static ?self $cached = null;

    public static function current(): self
    {
        if (self::$cached !== null) {
            return self::$cached;
        }

        try {
            if (Schema::hasTable('app_settings')) {
                $setting = self::first();
                if ($setting) {
                    return self::$cached = $setting;
                }
            }
        } catch (Throwable $e) {
            // Fall back to defaults if DB is not ready yet.
        }

        return self::$cached = new self(self::DEFAULTS);
    }

    public static function clearCache(): void
    {
        self::$cached = null;
    }

    public function fontCssFamily(): string
    {
        $font = self::AVAILABLE_FONTS[$this->font_accent] ?? self::AVAILABLE_FONTS['System Default'];

        return $font['css'];
    }

    public function googleFontUrl(): ?string
    {
        $font = self::AVAILABLE_FONTS[$this->font_accent] ?? null;

        if (!$font || empty($font['google'])) {
            return null;
        }

        return 'https://fonts.googleapis.com/css2?family=' . $font['google'] . '&display=swap';
    }

    public function isLightSidebar(): bool
    {
        $hex = ltrim((string) $this->sidebar_color, '#');

        if (strlen($hex) !== 6 || !ctype_xdigit($hex)) {
            return false;
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

        return $luminance > 0.6;
    }
}
