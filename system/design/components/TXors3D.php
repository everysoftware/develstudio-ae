<?

$result = array();

$result['GROUP']   = '3D';
$result['CLASS']   = basenameNoExt(__FILE__);
$result['CAPTION'] = 'Xors3D';
$result['SORT']    = 2000;
$result['NAME']    = 'xors3d';

$result['IS_ONE']  = true;
$result['MODULES'] = array('php_xors3d.dll');
$result['DLLS'] = array('Xors3d.dll', 'xPhysics.dll', 'xScript.dll', 'Squall.dll');

return $result;