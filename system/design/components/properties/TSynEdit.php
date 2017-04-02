<?

global $_c;

$_c->setConstList(array('shfTopToBottom','shfTopLineOnly'),0);

$result = array();

$result[] = array(
                  'CAPTION'=>t('Align'),
                  'TYPE'=>'combo',
                  'PROP'=>'align',
                  'VALUES'=>array('alNone', 'alTop', 'alBottom', 'alLeft', 'alRight', 'alClient', 'alCustom'),
                   'ADD_GROUP'=>true
                  );
$result[] = array(
                  'CAPTION'=>t('Active Line Color'),
                  'TYPE'=>'color',
                  'PROP'=>'activeLineColor',
                  );
$result[] = array(
                  'CAPTION'=>t('AlwaysShowCaret'),
                  'TYPE'=>'check',
                  'PROP'=>'alwaysShowCaret',
                  );				  
$result[] = array(
                  'CAPTION'=>t('Text'),
                  'TYPE'=>'text',
                  'PROP'=>'text',
                  );
/* $result[] = array(
                  'CAPTION'=>t('font'),
                  'TYPE'=>'font',
                  'PROP'=>'font',
                  'CLASS'=>'TFont',
                  );

$result[] = array('CAPTION'=>t('Font color'), 'PROP'=>'font->color');
$result[] = array('CAPTION'=>t('Font size'), 'PROP'=>'font->size');
$result[] = array('CAPTION'=>t('Font style'), 'PROP'=>'font->style'); */
_addfont($result);
$result[] = array(
                  'CAPTION'=>t('ShowLineNumbers'),
                  'TYPE'=>'check',
                  'PROP'=>'ShowLineNumbers',	
                  );


$result[] = array(
                  'CAPTION'=>t('Color'),
                  'TYPE'=>'color',
                  'PROP'=>'color',
                  );
$result[] = array(
                  'CAPTION'=>t('Right Edge Color'),
                  'TYPE'=>'color',
                  'PROP'=>'rightEdgeColor',
                  );
$result[] = array(
                  'CAPTION'=>t('Right Edge'),
                  'TYPE'=>'number',
                  'PROP'=>'rightEdge',
                  );
$result[] = array(
                  'CAPTION'=>t('ScrollHintFormat'),
                  'TYPE'=>'combo',
				  'VALUES'=>array('shfTopToBottom','shfTopLineOnly'),
                  'PROP'=>'scrollHintFormat',
                  );					  
$result[] = array(
                  'CAPTION'=>t('ScrollHintColor'),
                  'TYPE'=>'color',
                  'PROP'=>'scrollHintColor',
                  );
$result[] = array(
                  'CAPTION'=>t('Max Scroll Width'),
                  'TYPE'=>'number',
                  'PROP'=>'maxScrollWidth',
                  );
$result[] = array(
                  'CAPTION'=>t('Highlighter'),
                  'TYPE'=>'',
                  'PROP'=>'highlighter',
                  );
$result[] = array(
                  'CAPTION'=>t('Ctl3D'),
                  'TYPE'=>'check',
                  'PROP'=>'ctl3D',
                  );
$result[] = array(
                  'CAPTION'=>t('Want Returns'),
                  'TYPE'=>'check',
                  'PROP'=>'wantReturns',
                  );
$result[] = array(
                  'CAPTION'=>t('Want Tabs'),
                  'TYPE'=>'check',
                  'PROP'=>'wantTabs',
                  );

$result[] = array(
                  'CAPTION'=>t('Word Wrap'),
                  'TYPE'=>'check',
                  'PROP'=>'wordWrap',
                  );
$result[] = array(
                  'CAPTION'=>t('Read Only'),
                  'TYPE'=>'check',
                  'PROP'=>'readOnly',
                  );

$result[] = array(
                  'CAPTION'=>t('Scroll Bars'),
                  'TYPE'=>'combo',
                  'PROP'=>'scrollBars',
                  'VALUES'=>array('ssNone', 'ssHorizontal', 'ssVertical', 'ssBoth'),
                  );
$result[] = array(
                  'CAPTION'=>t('Border Style'),
                  'TYPE'=>'combo',
                  'PROP'=>'borderStyle',
                  'VALUES'=>array('bsNone', 'bsSingle'),
                  );
$result[] = array(
                  'CAPTION'=>t('Max Length'),
                  'TYPE'=>'number',
                  'PROP'=>'maxLength',
                  );
$result[] = array(
                  'CAPTION'=>t('Tab Width'),
                  'TYPE'=>'number',
                  'PROP'=>'tabWidth',
                  );
$result[] = array(
                  'CAPTION'=>t('Max Undo'),
                  'TYPE'=>'number',
                  'PROP'=>'maxUndo',
                  );
$result[] = array(
                  'CAPTION'=>t('ExtraLineSpacing'),
                  'TYPE'=>'number',
                  'PROP'=>'ExtraLineSpacing',
                  );

$result[] = array(
                  'CAPTION'=>t('Hint'),
                  'TYPE'=>'text',
                  'PROP'=>'hint',
                  );

$result[] = array(
                  'CAPTION'=>t('Tab Order'),
                  'TYPE'=>'number',
                  'PROP'=>'tabOrder',
                  );
$result[] = array(
                  'CAPTION'=>t('Tab Stop'),
                  'TYPE'=>'check',
                  'PROP'=>'tabStop',
                  );

$result[] = array(
                  'CAPTION'=>t('Options'),
                  'TYPE'=>'text',
                  'PROP'=>'options',
                  );

$result[] = array('CAPTION'=>t('selStart'), 'PROP'=>'selStart');
$result[] = array('CAPTION'=>t('selLength'), 'PROP'=>'selLength');
$result[] = array('CAPTION'=>t('selText'), 'PROP'=>'selText');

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

$result[] = array('CAPTION'=>t('p_Left'), 'PROP'=>'x','TYPE'=>'number','ADD_GROUP'=>1,'UPDATE_DSGN'=>1);
$result[] = array('CAPTION'=>t('p_Top'), 'PROP'=>'y','TYPE'=>'number','ADD_GROUP'=>1,'UPDATE_DSGN'=>1);
$result[] = array('CAPTION'=>t('Width'), 'PROP'=>'w','TYPE'=>'number','ADD_GROUP'=>1,'UPDATE_DSGN'=>1);
$result[] = array('CAPTION'=>t('Height'), 'PROP'=>'h','TYPE'=>'number','ADD_GROUP'=>1,'UPDATE_DSGN'=>1);

$result[] = array(
                  'CAPTION'=>t('Handle'),
                  'TYPE'=>'',
                  'PROP'=>'handle',
                  );
$result[] = array(
                  'CAPTION'=>t('CaretX'),
                  'TYPE'=>'',
                  'PROP'=>'CaretX',
                  );
$result[] = array(
                  'CAPTION'=>t('LastCaretX'),
                  'TYPE'=>'',
                  'PROP'=>'LastCaretX',
                  );
$result[] = array(
                  'CAPTION'=>t('FontSmoothing'),
                  'TYPE'=>'',
                  'PROP'=>'FontSmoothing',
                  );
$result[] = array(
                  'CAPTION'=>t('CaretY'),
                  'TYPE'=>'',
                  'PROP'=>'CaretY',
                  );
$result[] = array(
                  'CAPTION'=>t('IsScrolling'),
                  'TYPE'=>'',
                  'PROP'=>'IsScrolling',
                  );
$result[] = array(
                  'CAPTION'=>t('Class Name'),
                  'TYPE'=>'',
                  'PROP'=>'classname',
                  );
				  
return $result;