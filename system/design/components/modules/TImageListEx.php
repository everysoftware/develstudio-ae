<?

class TImageListEx extends __TNoVisual {
    
    public $class_name_ex = __CLASS__;
	//public  $class_name_ex = 'TImageList';
	
    public function __construct($onwer=nil,$init=true,$self=nil){
        parent::__construct($onwer, $init, $self);
          
        if ($init){
            $this->DrawingStyle = dsNormal;
            $this->ImageType = itImage;
        }
    }
    
    public function __initComponentInfo(){
        
        parent::__initComponentInfo();
        $il = new TImageList($this->parent);
		
        $il->DrawingStyle   = $this->DrawingStyle;
        $il->ImageType      = $this->ImageType;
        $il->BkColor        = $this->BkColor;
        $il->BlendColor     = $this->BlendColor;
        $il->Masked         = $this->Masked;
        $il->ShareImages    = $this->ShareImages;
        $il->height        = $this->xheight;
        $il->width         = $this->xwidth;
		$il->images          = $this->images;
        
        $tmp = $this->name;
        $this->name = '';
        $il->name = $tmp;
        eventEngine::updateIndex($il);
    }
}
?>