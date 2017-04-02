<?

$result = array();



$result[] = array(
                  'CAPTION'=>t('execute'),
                  'PROP'=>'execute()',
                  'INLINE'=>'boolean execute( void )',
                  );
$result[] = array(
                  'CAPTION'=>t('Assign Font'),
                  'PROP'=>'font->assign',
                  'INLINE'=>'font->assign ( TFont font )',
                  );
return $result;