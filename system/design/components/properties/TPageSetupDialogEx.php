<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('MarginBottom'),
                  'TYPE'=>'number',
                  'PROP'=>'MarginBottom',
				 );
$result[] = array(
                  'CAPTION'=>t('MarginLeft'),
                  'TYPE'=>'number',
                  'PROP'=>'MarginLeft',
				 );
$result[] = array(
                  'CAPTION'=>t('MarginRight'),
                  'TYPE'=>'number',
                  'PROP'=>'MarginRight',
				 );
$result[] = array(
                  'CAPTION'=>t('MarginTop'),
                  'TYPE'=>'number',
                  'PROP'=>'MarginTop',
				 );
$result[] = array(
                  'CAPTION'=>t('PageHeight'),
                  'TYPE'=>'number',
                  'PROP'=>'pageHeight',
				 );
$result[] = array(
                  'CAPTION'=>t('PageWidth'),
                  'TYPE'=>'number',
                  'PROP'=>'pageWidth',
				 );
$result[] = array(
                  'CAPTION'=>t('Units'),
                  'TYPE'=>'combo',
				  'VALUES' => array(
					'pmDefault',
					'pmInches',
					'pmMillimeters'
				  ),
                  'PROP'=>'units',
				 );
return $result;