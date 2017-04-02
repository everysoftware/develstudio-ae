<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('Align'),
                  'TYPE'=>'combo',
                  'PROP'=>'align',
                  'VALUES'=>array('alNone', 'alTop', 'alBottom', 'alLeft', 'alRight', 'alClient', 'alCustom'),
                   'ADD_GROUP'=>true
                  );

$result[] = array(
                  'CAPTION'=>t('Enable Visual Styles'),
                  'TYPE'=>'check',
                  'PROP'=>'enableVisualStyles',
                  );

$result[] = array(
                  'CAPTION'=>t('font'),
                  'TYPE'=>'font',
                  'PROP'=>'font',
                  'CLASS'=>'TFont',
                  );
$result[] = array(
                  'CAPTION'=>t('Highlight Text Color'),
                  'TYPE'=>'color',
                  'PROP'=>'highlighttextcolor',
                  );
$result[] = array(
                  'CAPTION'=>t('Row Height'),
                  'TYPE'=>'number',
                  'PROP'=>'rowheight',
                  );

$result[] = array(
                  'CAPTION'=>t('Border Style'),
                  'TYPE'=>'combo',
                  'PROP'=>'borderStyle',
                  'VALUES'=>array('bsNone', 'bsSingle'),
                  );
$result[] = array(
                  'CAPTION'=>t('Style'),
                  'TYPE'=>'combo',
                  'PROP'=>'style',
                  'VALUES'=>array('psDefault', 'psOffice2003', 'psOffice2007', 'psWhidbey'),
                  );
$result[] = array(
                  'CAPTION'=>t('Margin Color'),
                  'TYPE'=>'color',
                  'PROP'=>'marginColor',
                  );
$result[] = array(
                  'CAPTION'=>t('Grid Color'),
                  'TYPE'=>'color',
                  'PROP'=>'gridColor',
                  );
$result[] = array(
                  'CAPTION'=>t('Selection Color'),
                  'TYPE'=>'color',
                  'PROP'=>'selectionColor',
                  );
$result[] = array(
                  'CAPTION'=>t('Items'),
                  'TYPE'=>'',
                  'PROP'=>'items',
                  );
$result[] = array(
                  'CAPTION'=>t('Options'),
                  'TYPE'=>'text',
                  'PROP'=>'options',
                  );
$result[] = array(
                  'CAPTION'=>t('Images'),
                  'TYPE'=>'',
                  'PROP'=>'images',
                  );
$result[] = array(
                  'CAPTION'=>t('Splitter Position'),
                  'TYPE'=>'number',
                  'PROP'=>'splitterPosition',
                  );
$result[] = array(
                  'CAPTION'=>t('Collapse Glyph'),
                  'TYPE'=>'check',
                  'PROP'=>'collapseGlyph',
                  );
$result[] = array(
                  'CAPTION'=>t('Hint'),
                  'TYPE'=>'text',
                  'PROP'=>'hint',
                  );

$result[] = array(
                  'CAPTION'=>t('Cursor'),
                  'TYPE'=>'combo',
                  'PROP'=>'cursor',
                  'VALUES'=>$GLOBALS['cursors_meta'],
                  'ADD_GROUP'=>true,
                  );

$result[] = array(
                  'CAPTION'=>t('Sizes and position'),
                  'TYPE'=>'sizes',
                  'PROP'=>'',
                  'ADD_GROUP'=>true,
                  );

$result[] = array(
                  'CAPTION'=>t('Enabled'),
                  'TYPE'=>'check',
                  'PROP'=>'aenabled',
                  'REAL_PROP'=>'enabled',
                  'ADD_GROUP'=>true,
                  );

$result[] = array(
                  'CAPTION'=>t('visible'),
                  'TYPE'=>'check',
                  'PROP'=>'avisible',
                  'REAL_PROP'=>'visible',
                  'ADD_GROUP'=>true,
                  );


$result[] = array('CAPTION'=>t('p_Left'), 'PROP'=>'x','TYPE'=>'number','ADD_GROUP'=>true,'UPDATE_DSGN'=>1);
$result[] = array('CAPTION'=>t('p_Top'), 'PROP'=>'y','TYPE'=>'number','ADD_GROUP'=>true,'UPDATE_DSGN'=>1);
$result[] = array('CAPTION'=>t('Width'), 'PROP'=>'w','TYPE'=>'number','ADD_GROUP'=>true,'UPDATE_DSGN'=>1);
$result[] = array('CAPTION'=>t('Height'), 'PROP'=>'h','TYPE'=>'number','ADD_GROUP'=>true,'UPDATE_DSGN'=>1);

return $result;