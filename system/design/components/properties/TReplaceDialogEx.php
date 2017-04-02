<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('Text To Find'),
                  'TYPE'=>'components',
                  'PROP'=>'findText',
                  );
$result[] = array(
                  'CAPTION'=>t('Replace on:'),
                  'TYPE'=>'components',
                  'PROP'=>'replaceText',
                  );
				  
return $result;