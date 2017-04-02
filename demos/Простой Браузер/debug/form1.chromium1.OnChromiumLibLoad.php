<?php // это событие выполняется перед загрузкой dll библиотеки Chromium
// только перед загрузкой мы можем задать опции нашим браузерам

$cachePath = DOC_ROOT . '/cache/'; // если не указать, кеш не будет сохраняться на диск
$userAgent = 'My Browser 1.0';
$version   = '1.0';
$locale    = '';
$logFile   = '';
$extraPluginPath = ''; // путь к папке с плагинами, как оно работает, пока загадка
$localeStorageQuote = 5 * 1024 * 1024; // bytes // во всех браузерах это ограничение = 5 МБ
$sessionStorageQuota = 0; // no limit, 0 - без лимита
$jsFlags = 0;
$autoDetectProxy = true;

// set setting for all Chromium in App
chromium_settings(
        $cachePath,
        $userAgent,
        $version,
        $locale,
        $logFile,
        $extraPluginPath,
        $localeStorageQuote,
        $sessionStorageQuota,
        $jsFlags,
        $autoDetectProxy
);


// set filter for PHP.call() js method
/*
    здесь можно задать фильтр для вызова разрешенных php функций из JavaScript
    на страницах веб-браузера. Вызов php функций из js далается так:
    
    var result = PHP.call('myFunction1', arg1, arg2, arg3 ...);
    
    P.S. В целях безопастности, тщательно проверяйте свои разрешенные функции
*/
chromium_allowedcall(array('myFunction1', 'myFunction2', 'myClass::myMethod1'));
