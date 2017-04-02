<?php

class TScreenRecorder extends __TNoVisual
{
	public $class_name_ex = __CLASS__;
	
	public function __construct($owner=nil,$init=true,$self=nil)
	{
        parent::__construct($owner,$init,$self);
		
		if( $init )
		{
		}
	}
	
	public function __initComponentInfo()
	{
		parent::__initComponentInfo();
		global $x;
			
		$x = new DOTNET("ScreenRecord", "ScreenRecord.myclass" );  
	}
	
	public function Start($path, $fps, $kbit)
	{
		global $x;
		
		if( $x )
		{
			$x->Start($path, $fps, $kbit);  
		}
	}

	public function Save()
	{
		global $x;
		
		if( $x )
		{
			$x->Save();
		}		
	}
}

?>