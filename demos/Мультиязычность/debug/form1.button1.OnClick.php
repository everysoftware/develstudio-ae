<?php if ( c("Form1->langList")->itemIndex == 0 ){
   $lang = 'ru';
} else {
   $lang = 'en';
}

ini::open(DOC_ROOT . "config.ini");
ini::write("main", "lang", $lang);


alert("Перезагрузите программу для применения настроек");
