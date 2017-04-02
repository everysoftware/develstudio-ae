<?

class TFButton extends TLabel {
    
    public $class_name_ex = __CLASS__;
function set_onMouseDown($v){
		event_set($this->self,'onMouseDown','TFButton::onMouseDown');
}
function set_onMouseUp($v){
		event_set($this->self,'onMouseUp','TFButton::onMouseUp'); 
}
function __initComponentInfo(){
		event_set($this->self,'onMouseDown','TFButton::onMouseDown');
		event_set($this->self,'onMouseUp','TFButton::onMouseUp');
}
function setTime(){
			$this->caption = date('H:m:s');
}
function setDate(){
			$this->caption = date('d.m.y');
}
function in_utf8($text){
			$this->caption = iconv('Windows-1251','UTF-8',$text);
}
function in_windows1251($text){
	$this->caption = iconv('UTF-8','Windows-1251',$text);
}
function in_base64_encode($text){
	$this->caption = base64_encode($text);
}
function in_base64_decode($text){
	$this->caption = base64_decode($text);
}
function in_md5($text){
	$this->caption = md5($text);
}
function in_sha1($text){
	$this->caption = sha1($text);
}

    public function __construct($onwer=nil,$init=true,$self=nil){
  parent::__construct($onwer, $init, $self);
        if ($init){
if (!$GLOBALS['APP_DESIGN_MODE']){
$this->__initComponentInfo(); }
$self = $this;
$font = $self->font;
$font->name = 'Calibri';
$self->layout = tlCenter;
$font->size = 11;
$self->color = 0x003C4CE7;
$self->colorTwo = 0x002B39C0;
$self->alignment = taCenter;
$font->color = clWhite;
$self->transparent = false;
$self->autosize = false; 
}}
		static function onMouseDown($self, $button){
			global $color;
			if($button==0){
				$color = c($self)->color;
c($self)->color = c($self)->colorTwo;
			}
		}
				static function onMouseUp($self, $button){
					global $color;
			if($button==0){
c($self)->color = $color;
			}
		}
}