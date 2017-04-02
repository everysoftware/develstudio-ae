<?php // загружаем настройки
if ( file_exists(DOC_ROOT . "config.ini") ){
   ini::open("config.ini");
   ini::read("main", "lang", $lang);
}

if (!$lang) $lang = 'ru';

// переводим программу
c("locale1")->lang = $lang;
c("locale1")->enable = true;

if ( $lang == 'ru' ){
   c("Form1->langList")->itemIndex = 0;
} else {
   c("Form1->langList")->itemIndex = 1;
}
