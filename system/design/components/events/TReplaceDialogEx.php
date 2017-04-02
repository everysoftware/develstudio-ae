<?

$result = array();


$result[] = array(
                  'CAPTION'=>t('On Show'),
                  'EVENT'=>'onShow',
                  'INFO'=>'%func%($self)',
                  'ICON'=>'onshow',
                  );
				  
$result[] = array(
                  'CAPTION'=>t('On Replace'),
                  'EVENT'=>'onReplace',
                  'INFO'=>'%func%($self)',
                  'ICON'=>'onreplace',
                  );
return $result;