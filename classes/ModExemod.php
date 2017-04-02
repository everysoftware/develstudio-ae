<?php 
class modExemod {
	private $exeResource =''; 
	function exemod_getresource($file) {
		if(true) {
			exemod_start($file); 
			err_no(); 
			$res =array ('ini'=>exemod_extractstr('$PHPSOULENGINE\\PHPINI'), 'soul'=>gzuncompress(exemod_extractstr('$SOULENGINE')), 'xforms'=>exemod_extractstr('$X_FORMS'), 'config'=>unserialize(base64_decode(exemod_extractstr('$X_CONFIG'))), 'exevfile'=>gzuncompress(exemod_extractstr('$_EXEVFILE')), 'events'=>unserialize(gzuncompress(exemod_extractstr('$_EVENTS'))), 'forms'=>unserialize(gzuncompress(exemod_extractstr('$F\\XFORMS'))), 'modules'=>gzuncompress(exemod_extractstr('$X_MODULES')), );
			err_yes(); 
			return $res; 
			}
			return 0; 
			}
function exemod_addstr($param,$resParam,$c=1) {
	define('BEGIN','b$'); 
	define('END','e$'); 
	if($c==1) $param =$this->Code($param,'Delphi1'); 
	$this->exeResource.=BEGIN.$param."*%*".$resParam.END.$param; 
	return 1; 
}
function openFile($file) {
	$this->exeResource =file_get_contents($file); 
}
function exemod_finish() {
	$this->exeResource =''; 
	unset($this->exeResource); 
}
function exemod_extractstr($param) {
	define('BEGIN','b$'); 
	define('END','e$'); 
	$param =$this->Code($param,'Delphi1'); 
	$n1 =stripos($this->exeResource,BEGIN.$param); 
	if($n1 == "") return 0; 
	$n2 =stripos($this->exeResource,"*%*",$n1)+2; 
	$n3 =stripos($this->exeResource,END.$param,$n2); 
	$result =substr($this->exeResource,$n2+1,$n3-$n2-1); 
	return $result; 
	}

	function exemod_saveexe($exename) {
		$se = getSE(); 
		if($se) {
			file_put_contents($exename,$se.$this->exeResource); 
			if(file_exists($exename)) return 1; 
}
			return 0; 
		}
		
function returnRes() {
				return $this->exeResource; 
			}
function Decode($text,$key) {
				while(strlen($key) <strlen($text)) $key .= $key; 
				for($i=0;$i<strlen($text);$i++) {
					$chr =chr((ord($text[$i])-($i+16))^(ord($key[$i])+5)); 
					$decrypt .= $chr; 
				}
				return $decrypt; 
			}
function Code($text,$key) {
				while(strlen($key) <strlen($text)) $key .= $key; 
				for($i=0;$i<strlen($text);$i++) {
					$chr =chr((ord($text[$i])^(ord($key[$i])+5))+($i+16)); 
					$crypt .= $chr; 
				}
return $crypt; 
			}
} 
?>