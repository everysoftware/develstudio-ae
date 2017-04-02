<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('Ссылка на файл'),
                  'TYPE'=>'text',
                  'PROP'=>'url',
                  );


$result[] = array(
                  'CAPTION'=>t('Громкость(0-500)'),
                  'TYPE'=>'text',
                  'PROP'=>'volume',
                  );
$result[] = array(
                  'CAPTION'=>t('Цикличность'),
                  'TYPE'=>'check',
                  'PROP'=>'repeat',
                  );				  

$result[] = array(
                  'CAPTION'=>t('Играть при старте'),
                  'TYPE'=>'check',
                  'PROP'=>'PlayOnStart',
                  );


$result[] = array(
                  'CAPTION'=>t('Priority'),
                  'TYPE'=>'combo',
                  'PROP'=>'priority',
                  'VALUES'=> array('tpIdle', 'tpLowest', 'tpLower', 'tpNormal', 'tpHigher', 'tpHighest',
                                    'tpTimeCritical'),
                  );

return $result;

?>