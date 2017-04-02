<?

class TXors3D extends __TNoVisual {
    
    public $class_name_ex = __CLASS__;
    public $picture;
    
    public function __construct($onwer=nil,$init=true,$self=nil){
        parent::__construct($onwer, $init, $self);
        if ($init){
			$this->dsplash = 1;
        }        
    }
    
      
    public function __initComponentInfo(){
        parent::__initComponentInfo();
		if($this->dsplash){
			xSetEngineSetting("Splash::TilingTime","0");
			xSetEngineSetting("Splash::AfterTilingTime","0"); 
		}
    }
}

?>