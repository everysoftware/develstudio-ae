<?
class Crup{
public $class_name_ex = _CLASS_;
function num($numbers){
$x=0;
while($x<$numbers){
$x++;
if( $x > 1){ $tt .= _BR_;}
$tt .= $x;
}
return $tt;
}

function ObjectsAct($objlist, $act){
if( !is_array($objlist)  ){
$objlist = explode("\n", $objlist);
}
foreach( $objlist as $obj ){
eval("c(".$obj->name.")->$act");
}}

function FuncAct($params, $func){
if( !is_array($params) ){
$params = explode("\n", $params);
}
foreach( $params as $param ){
eval("$func($param);");
}}

function repeat($max, $code, $endcode=false){
$x=0;
while($x < $max){
$x += 1;
if( $x > 1){
$ecode .= _BR_;
}
$ecode .= $code;
}
if($endcode){
$ecode .= $endcode;
}
eval( $ecode );
}

function array2string($array, $BR=true){
foreach($array as $ar){
$cc++;
if( $cc>1 ){
if( $BR == true){
$arr .= _BR_;
}
}
$arr .= $ar;
}
return $arr;
}

function string2array($string){
return explode("\n", $string);
}

function exists_sa($hay, array $needles, $mode=1){
foreach($needles as $ned){
if( strpos($hay, $ned) ){
if($mode == 1){
$rr .= true;
}else{
$rr = true;
}
}
if( !strpos($hay, $ned) ){
if($mode == 1){
$rr .= false;
}else{
$rr = false;
}
}
}
return $rr;
}

function exists_as($hays, $needle, $mode=1){
foreach($hays as $hay){
if( strpos($hay, $needle) ){
if($mode == 1){
$rr .= true;
}else{
$rr = true;
}
}

if( !strpos($hay, $needle) ){
if($mode == 1){
$rr .= false;
}else{
$rr = false;
}
}
}

return $rr;
}

function exists_aa($hays, $needles, $mode=1){
$num=0;
foreach($hays as $hay){
foreach( $needles as $ned){
if( $hay == $ned){
$rr += 1;
}}}
return $rr;
}

function info($lang){
if( $lang == 'ru'){
return 'Crup - Класс с повторениями для помощи пользователям';
}
if( $lang == 'ua' ){
return 'Crup - Класс з повтореннями для зручнішого використання РНР';
}
if( $lang == 'en'){
return 'Crup - Class with repeats, created for help up user';
}
}


function lecho($text, $form, $title){
$fm = new TForm();
if( $form ){
$fm->parent = $form;
}
$fm->show();
if( !$title ){
#!_TITLE_!#
if( $fm->parent->caption ){$fm->caption = $fm->parent->caption;}else{$fm->caption = 'Echo';};
}else{
$fm->caption = $title;
}
$fm->w = 0;
$fm->h = 0;
$fm->autoSize = 1;
$fm->position = poScreenCenter;
$fm->borderStyle = bsToolWindow;
$lastY = 5;
$texp = explode("\n", $text);
foreach($texp as $ltex){
	if( strpos($ltex, 'http:') ){
		$lb = new TLinkLabel($fm);
		$lb->parent = $fm;
		$lb->caption = $ltex;
		$ll = explode(' ', $ltex);
		if( is_array($ll) ){
		foreach( $ll as $lbn){
		if( !strpos($lbn, 'http:') ){
		$clt =  str_ireplace($ll, '', $ltex);
		}
        }
        }
        if( $clt > ' '){
		$lb->link  = $clt;
		}else{
		$lb->link  = $ltex;
		}
		$lb->show();
	}
    if( !strpos($ltex, 'http:') ){
		$lb = new TLabel($fm);
		$lb->parent = $fm;
		$lb->caption = $ltex;
		$lb->layout = taCenter;
		$lb->x = 10;
		$lb->show();
	}
	$lb->autoSize = 1;
	$lb->autoSize = 0;
	$lb->x = 10;
	$lb->y = $lastY + 15;
	$lastY = $lb->y;
	$lb->layout = 'tlCenter';
}
$fm->autoSize = 0;
foreach( $fm->get_componentList() as $las){
$fm->h += $las->y;
}
$fm->hide();
$fm->showModal();
}
}
