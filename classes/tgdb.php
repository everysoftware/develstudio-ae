
<?
class TGDBtn extends TScrollBox{
public $class_name = __CLASS__;
public $class_name_ex = __CLASS__;

public function __construct($owner=nil, $init=true, $self=nil){
	parent::__construct($owner, $init, $self);
	if($init){
	$this->gd = gdVertical;
	$this->color_1 = $this->mcolor_1 = $this->dcolor_1 = clWhite;
	$this->color_2 = clLtGray;
	$this->mcolor_2 = clGray;
	$this->dcolor_2 = clBlack;
	}
}
	public function __initComponentInfo(){
	 $this->borderStyle = bsNone;
	 $this->text = 'AAAQA~!!';
	 $image = new TMImage();
	 $image->parent = $this;
	 $image->h = 100;
	 $image->w = 250;
	 $image->y = 0;
	 $cvn = new TControlCanvas($image);
	 $cvn->control = $image;	
	 create_gradient($image,$cvn, clWhite, clGray);
	 }
	
    public function __sw_gd($obj, $col1, $col2){
     $canv = new TControlCanvas($obj);
		switch( $obj->gd ){
		case gdVertical:
			create_gradient($obj, $canv, $col1, $col2);
		break;
		
		case gdHorizontal:
			create_gradient($obj, $canv, $col1, $col2, true);
		break;
		
		case gdBoth:
			create_gradient($obj, $canv, $col1, $col2, false, true);
		break;
		}
	}
}