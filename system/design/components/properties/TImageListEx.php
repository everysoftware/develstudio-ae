<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('Height'),
                  'TYPE'=>'text',
                  'PROP'=>'height',
                  );
$result[] = array(
                  'CAPTION'=>t('Width'),
                  'TYPE'=>'text',
                  'PROP'=>'width',
                  );
                  
$result[] = array(
                  'CAPTION'=>t('AllocBy'),
                  'TYPE'=>'number',
                  'PROP'=>'AllocBy',
                  );
                  
$result[] = array(
                  'CAPTION'=>t('Background Color'),
                  'TYPE'=>'color',
                  'PROP'=>'BkColor',
                  );
$result[] = array(
                  'CAPTION'=>t('Blend Color'),
                  'TYPE'=>'color',
                  'PROP'=>'BlendColor',
                  );
                  
$result[] = array(
                  'CAPTION'=>t('Drawing Style'),
                  'TYPE'=>'combo',
                  'PROP'=>'drawingStyle',
                  'VALUES'=>array('dsFocused', 'dsSelected', 'dsNormal', 'dsTransparent'),
                  );    
$result[] = array(
                  'CAPTION'=>t('Image Type'),
                  'TYPE'=>'combo',
                  'PROP'=>'imageType',
                  'VALUES'=>array('itImage', 'itMask'),
                  );  


$result[] = array(
                  'CAPTION'=>t('Masked'),
                  'TYPE'=>'check',
                  'PROP'=>'masked',
                  );

$result[] = array(
                  'CAPTION'=>t('Share Images'),
                  'TYPE'=>'check',
                  'PROP'=>'shareImages',
                  );

$result[] = array(
                  'CAPTION'=>t('Images'),
                  'TYPE'=>'',
                  'PROP'=>'images',
                  );

return $result;