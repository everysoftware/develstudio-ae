<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('Add Line'),
                  'PROP'=>'lines->add()',
                  'INLINE'=>'lines->add ( string text )',
                  );
$result[] = array(
                  'CAPTION'=>t('Delete Line'),
                  'PROP'=>'lines->delete()',
                  'INLINE'=>'lines->delete ( int index )',
                  );
$result[] = array(
                  'CAPTION'=>t('Clear'),
                  'PROP'=>'lines->clear()',
                  'INLINE'=>'lines->clear ( void )',
                  );
$result[] = array(
                  'CAPTION'=>t('Insert Line'),
                  'PROP'=>'lines->insert()',
                  'INLINE'=>'lines->insert ( int index, string text )',
                  );
$result[] = array(
                  'CAPTION'=>t('loadFromFile'),
                  'PROP'=>'loadFromFile()',
                  'INLINE'=>'loadFromFile ( string fileName )',
                  );
$result[] = array(
                  'CAPTION'=>t('Undo'),
                  'PROP'=>'undo()',
                  'INLINE'=>'undo ( void )',
                  );
$result[] = array(
                  'CAPTION'=>t('Clear Selection'),
                  'PROP'=>'clearSelection()',
                  'INLINE'=>'clearSelection ( void )',
                  );
$result[] = array(
                  'CAPTION'=>t('Cut'),
                  'PROP'=>'CutToClipboard()',
                  'INLINE'=>'CutToClipboard ( void )',
                  );
$result[] = array(
                  'CAPTION'=>t('Copy'),
                  'PROP'=>'CopyToClipboard()',
                  'INLINE'=>'CopyToClipboard ( void )',
                  );		
$result[] = array(
                  'CAPTION'=>t('Paste'),
                  'PROP'=>'PasteFromClipboard()',
                  'INLINE'=>'PasteFromClipboard ( void )',
                  );				  
$result[] = array(
                  'CAPTION'=>t('saveToFile'),
                  'PROP'=>'saveToFile()',
                  'INLINE'=>'saveToFile ( string fileName )',
                  );
$result[] = array(
                  'CAPTION'=>t('Assign Font'),
                  'PROP'=>'font->assign()',
                  'INLINE'=>'font->assign ( TFont font )',
                  );
$result[] = array(
                  'CAPTION'=>t('setFocus'),
                  'PROP'=>'setFocus()',
                  'INLINE'=>'setFocus ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('Set date'),
                  'PROP'=>'setDate()',
                  'INLINE'=>'setDate ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('Set time'),
                  'PROP'=>'setTime()',
                  'INLINE'=>'setTime ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('Show'),
                  'PROP'=>'show()',
                  'INLINE'=>'show ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('Hide'),
                  'PROP'=>'hide()',
                  'INLINE'=>'hide ( void )',
                  );


$result[] = array(
                  'CAPTION'=>t('To back'),
                  'PROP'=>'toBack()',
                  'INLINE'=>'toBack ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('To front'),
                  'PROP'=>'toFront()',
                  'INLINE'=>'toFront ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('Invalidate'),
                  'PROP'=>'invalidate()',
                  'INLINE'=>'invalidate ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('Repaint'),
                  'PROP'=>'repaint()',
                  'INLINE'=>'repaint ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('Perform'),
                  'PROP'=>'perform',
                  'INLINE'=>'perform ( string msg, int hparam, int lparam )',
                  );

$result[] = array(
                  'CAPTION'=>t('Create'),
                  'PROP'=>'create',
                  'INLINE'=>'create ( [object parent = activeForm] )',
                  );

$result[] = array(
                  'CAPTION'=>t('Free'),
                  'PROP'=>'free()',
                  'INLINE'=>'free ( void )',
                  );
return $result;