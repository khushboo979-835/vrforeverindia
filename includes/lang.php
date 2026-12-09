<?php
/**
 * Multi-language Loader & Switcher (EN, HI, BN, OR)
 */
define('SUPPORTED_LANGS', ['en', 'hi', 'bn', 'or']);

function getLang(): string
{
    static $lang = null;
    if ($lang !== null) {
        return $lang;
    }

    if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
        $lang = $_GET['lang'];
        $_SESSION['lang'] = $lang;
        setcookie('vr_lang', $lang, [
            'expires' => time() + (86400 * 30),
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    } elseif (isset($_SESSION['lang']) && in_array($_SESSION['lang'], SUPPORTED_LANGS, true)) {
        $lang = $_SESSION['lang'];
    } elseif (isset($_COOKIE['vr_lang']) && in_array($_COOKIE['vr_lang'], SUPPORTED_LANGS, true)) {
        $lang = $_COOKIE['vr_lang'];
        $_SESSION['lang'] = $lang;
    } else {
        $lang = 'en';
    }
    return $lang;
}

function loadTranslations(): array
{
    static $translations = null;
    if ($translations === null) {
        $lang = getLang();
        $enFile = __DIR__ . '/../lang/en.php';
        $langFile = __DIR__ . '/../lang/' . $lang . '.php';
        $en = file_exists($enFile) ? require $enFile : [];
        $current = ($lang !== 'en' && file_exists($langFile)) ? require $langFile : [];
        $translations = array_merge($en, $current);
    }
    return $translations;
}

function t(string $key, string $default = ''): string
{
    $trans = loadTranslations();
    return $trans[$key] ?? ($default !== '' ? $default : $key);
}

/**
 * Get localized field from a DB row (e.g. name_hi, fallback to name_en)
 */
function tField(array $row, string $baseField): string
{
    $lang = getLang();
    $col = $baseField . '_' . $lang;
    if (!empty($row[$col])) {
        return (string)$row[$col];
    }
    $fallback = $baseField . '_en';
    return (string)($row[$fallback] ?? '');
}
