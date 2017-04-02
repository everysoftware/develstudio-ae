<?
class TPageSetupDialogEx extends __TNoVisual {

	public $class_name_ex = __CLASS__;

	public function __initComponentInfo(){
		parent::__initComponentInfo();
		
		$dlg = new TPageSetupDialog($this->parent);
		$dlg->MarginBottom = $this->MarginBottom;
		$dlg->MarginTop = $this->MarginTop;
		$dlg->MarginRight = $this->MarginRight;
		$dlg->MarginLeft = $this->MarginLeft;
		
		$dlg->PageHeight = $this->PageHeight;
		$dlg->PageWidth = $this->PageWidth;
		$dlg->Units = $this->Units;
	
		$tmp = $this->name;
        $this->name = '';
        $dlg->name = $tmp;
        eventEngine::updateIndex($dlg);
	}
	
	public function __construct($owner = nil, $init = true, $self = nil){
		parent::__construct($owner, $init, $self);
		
		if ($init)
		{
			$this->units = 'pmDefault';
			$this->MarginBottom = 2500;
			$this->MarginTop = 2500;
			$this->MarginLeft = 2500;
			$this->MarginRight = 2500;
			$this->PageHeight = 29700;
			$this->PageWidth = 21000;
		}
	}
}
