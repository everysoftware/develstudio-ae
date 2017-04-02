<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('Caption'),
                  'TYPE'=>'text',
                  'PROP'=>'caption',
                  );
$result[] = array(
                  'CAPTION'=>t('Name'),
                  'TYPE'=>'text',
                  'PROP'=>'name',
                  );
$result[] = array(
                  'CAPTION'=>t('Short Cut'),
                  'TYPE'=>'text',
                  'PROP'=>'shortCut',
                  );
$result[] = array(
                  'CAPTION'=>t('Default'),
                  'TYPE'=>'check',
                  'PROP'=>'default',
                  );
$result[] = array(
                  'CAPTION'=>t('Break'),
                  'TYPE'=>'combo',
                  'PROP'=>'break',
				  'VALUES' => array('mbNone', 'mbBarBreak', 'bmBreak'),
                  );
$result[] = array(
                  'CAPTION'=>t('Checked'),
                  'TYPE'=>'check',
                  'PROP'=>'checked',
                  );
$result[] = array(
                  'CAPTION'=>t('RadioItem'),
                  'TYPE'=>'check',
                  'PROP'=>'radioItem',
                  );
$result[] = array(
                  'CAPTION'=>t('GroupIndex'),
                  'TYPE'=>'number',
                  'PROP'=>'groupIndex',
                  );
$result[] = array(
                  'CAPTION'=>t('AutoMerge'),
                  'TYPE'=>'check',
                  'PROP'=>'autoMerge',
                  );
$result[] = array(
                  'CAPTION'=>t('Images'),
                  'TYPE'=>'',
                  'PROP'=>'images',
                  );
$result[] = array(
                  'CAPTION'=>t('Image Index'),
                  'TYPE'=>'number',
                  'PROP'=>'imageIndex',
                  );
$result[] = array(
                  'CAPTION'=>t('GroupIndex'),
                  'TYPE'=>'number',
                  'PROP'=>'groupIndex',
                  );
return $result;