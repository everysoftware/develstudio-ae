<?

function replaceSr($str){}
function replaceSl($str){}

// играет системный звук
function message_beep($flag){}

// возвращает псевдо-случайно целое число от 0 до X
function random($x){}

// копирует текст в буфер обмена
function clipboard_setText($text){}

// возвращает текст из буфера обмена
function clipboard_getText(){}

// копирует массив файлов в буфер
function clipboard_setFiles($files){}

// возвращает массив файлов из буфера
function clipboard_getFiles(){}

// копирует картинку из текста или компонента в буфер обмена
function clipboard_assign($picture, $format = null){}

//Закрывает всю программу
function halt(){}

// Декодировать JSON
function json_decode( $json, $assoc = false, $depth = 512, $options = 0 ){}

// Закодировать JSON
function json_encode( $value, $options = 0, $depth = 512 ){}

// Последняя ошибка JSON
function json_last_error(){}

function __rtii_set($self, $prop, $v){}

function __rtii_link($self, $prop_name){}

function __rtii_get($self, $prop){}

function __rtii_exists($self, $prop){}

function __rtii_class($self){}

function __rtii_set_object($self, $prop, $self){}

function __rtii_is_class($self, $class){}

// задержка (в милисекундах)
function delay($ms){}

// аналог eval
function runcode($code){}

// узнать позицию курсора X
function cursor_pos_x(){}

// узнать позицию курсора Y
function cursor_pos_y(){}

function application_terminate(){}

function application_minimize(){}

function application_processmessages(){}

function application_restore(){}

function application_messagebox($msg, $caption, $mode){}

function application_find_component($name){}

function application_set_title($str){}

function application_tofront(){}

function application_get_title(){}

function application_prop($prop, $v){}

function shell_execute($wait, $command, $file, $program, $mode, $show_mode){}

function shell_execute_wait($file, $params, $mode, $show_mode){}

// убить процесс
function kill_task($process){}

function receiver_send($handle, $msg){}

// Получить Handle Reciever'a
function receiver_handle(){}

// Установить позицию курсора
function setcursorpos($x, $y){}

// Установить позицию Caret
function setcaretpos($x, $y){}

// Проверить процесс на существование
function exists_task($name){}

function exemod_start($file){}

function exemod_addstr($name, $data){}

function exemod_extractstr($name){}

function exemod_addfile($name, $data){}

function exemod_extractfile($name){}

function exemod_exists($name){}

function exemod_erase($name){}

function exemod_extractstream($name){}

function exemod_addstream($name, $data){}

function exemod_finish(){}

function exemod_saveexe($file){}

// Конвертирует базовый класс в наследованный ("усыновляет"). Дополняет методы наследованными при необходимости.
function runkit_class_adopt($classname, $parentname){}
// Конвертирует наследующий класс в базовый, удаляет из него наследуемые методы.
function runkit_class_emancipate($classname){}
// Объявляет константу. Схожа с функцией define(), но позволяет создавать локальные константы внутри классов.
function runkit_constant_add($constname, $value){}
// Переназначить уже определенную константу.
function runkit_constant_redefine($constname , $newvalue){}
// Удаляет уже определенную константу.
function runkit_constant_remove($constname){}
// Добавляет новую функцию аналогично create_function
function runkit_function_add($funcname ,$arglist, $code){}
// Копирует функцию с новым именем
function runkit_function_copy($funcname, $targetname){}
// Заменяет определение функции новой реализацией.
function runkit_function_redefine($funcname, $arglist, $code){}
// Удаляет определенную функцию
function runkit_function_remove ($funcname){}
// Переименовывает функцию
function runkit_function_rename($funcname, $newname){}

function gui_propSet($self, $property, $value){}
function gui_propGet($self, $property){}
function gui_readStr($self, $str){}
function gui_create($class_name_ex){}
function gui_destroy($self){}
function gui_criticalCreate($class_name_ex){}
function gui_criticalDestroy($class_name_ex){}
function gui_confirm($text){}
function gui_doubleBuffer($self, $value){}
function gui_formClose($form){}
function gui_formCreate($form){}
function gui_formSetMain($form){}
function gui_formShowModal($form){}
function gui_gethandle($self){}
function gui_isFocused($self){}
function gui_message($text){}
function gui_owner($self){}
function gui_parent($self){}
function gui_propExists($self, $property){}
function gui_propList($self){}
function gui_propType($self, $property){}
function gui_registerSuperGlobal($name, $v){}
function gui_repaint($self){}
function gui_safedestroy($self){}
function gui_safemessage($text){}
function gui_setfocus($self){}