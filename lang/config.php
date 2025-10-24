<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$supported_languages = ['en', 'ar'];
$default_language = 'en';
function getCurrentLang()
{
    global $default_language;

    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ar'])) {
        $_SESSION['lang'] = $_GET['lang'];
        return $_GET['lang'];
    }

    if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], ['en', 'ar'])) {
        return $_SESSION['lang'];
    }

    if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
        $browser_lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
        if (in_array($browser_lang, ['en', 'ar'])) {
            $_SESSION['lang'] = $browser_lang;
            return $browser_lang;
        }
    }

    $_SESSION['lang'] = $default_language;
    return $default_language;
}

function switchLang($lang)
{
    global $supported_languages;

    if (in_array($lang, $supported_languages)) {
        $_SESSION['lang'] = $lang;
        return true;
    }
    return false;
}
function t($key, $params = [])
{
    $current_lang = getCurrentLang();
    $lang_file = __DIR__ . '/' . $current_lang . '.php';

    if (file_exists($lang_file)) {
        $translations = include $lang_file;

        if (isset($translations[$key])) {
            $translation = $translations[$key];

            if (!empty($params)) {
                foreach ($params as $param_key => $param_value) {
                    $translation = str_replace(':' . $param_key, $param_value, $translation);
                }
            }

            return $translation;
        }
    }

    return $key;
}
function getLangDir()
{
    return getCurrentLang() === 'ar' ? 'rtl' : 'ltr';
}

function getLangAttr()
{
    return getCurrentLang();
}

function isRTL()
{
    return getCurrentLang() === 'ar';
}

function getOppositeLang()
{
    return getCurrentLang() === 'en' ? 'ar' : 'en';
}
function getLangName($lang = null)
{
    if ($lang === null) {
        $lang = getCurrentLang();
    }

    $names = [
        'en' => ['en' => 'English', 'ar' => 'الإنجليزية'],
        'ar' => ['en' => 'English', 'ar' => 'العربية']
    ];

    return $names[getCurrentLang()][$lang] ?? $lang;
}

function getLangFlag($lang = null)
{
    if ($lang === null) {
        $lang = getCurrentLang();
    }
    $flagClasses = [
        'en' => 'fi fi-gb',
        'ar' => 'fi fi-sy',
    ];
    $class = $flagClasses[$lang] ?? 'fi fi-xx';
    return '<span class="' . $class . '"></span>';
}

function getLocalizedField(array $row, string $baseKey): string
{
    $lang = getCurrentLang();
    $localizedKey = $baseKey . '_' . $lang;
    if (isset($row[$localizedKey]) && trim((string)$row[$localizedKey]) !== '') {
        return (string)$row[$localizedKey];
    }
    return (string)($row[$baseKey] ?? '');
}

function formatDate($date, $format = null)
{
    $current_lang = getCurrentLang();

    if ($format === null) {
        $format = $current_lang === 'ar' ? 'j F Y' : 'F j, Y';
    }

    return date($format, strtotime($date));
}

function getCurrentLangForHTML()
{
    return getCurrentLang();
}
