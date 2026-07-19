<?php
namespace App\Core;

/**
 * كلاس دعم اللغات (i18n)
 * Internationalization Support
 */
class Lang
{
    private static ?Lang $instance = null;
    private array $translations = [];
    private string $currentLang;

    private function __construct()
    {
        $this->currentLang = $_SESSION['lang'] ?? 'ar';
        $this->load($this->currentLang);
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * تحميل ملف اللغة
     */
    private function load(string $lang): void
    {
        $file = LANG_PATH . '/' . $lang . '.php';
        if (file_exists($file)) {
            $this->translations = require $file;
        }
    }

    /**
     * الحصول على ترجمة مفتاح
     */
    public function get(string $key, array $replace = []): string
    {
        $text = $this->translations[$key] ?? $key;

        foreach ($replace as $search => $val) {
            $text = str_replace(':' . $search, $val, $text);
        }

        return $text;
    }

    /**
     * تغيير اللغة
     */
    public function setLang(string $lang): void
    {
        if (in_array($lang, ['ar', 'en'])) {
            $this->currentLang = $lang;
            $_SESSION['lang'] = $lang;
            self::$instance = null; // إعادة تهيئة
        }
    }

    /**
     * الحصول على اللغة الحالية
     */
    public function current(): string
    {
        return $this->currentLang;
    }

    /**
     * هل اللغة عربية؟
     */
    public function isRtl(): bool
    {
        return $this->currentLang === 'ar';
    }
}
