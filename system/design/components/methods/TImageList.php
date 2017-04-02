<?

$result = array();



$result[] = array(
                  'CAPTION'=>t('Add'),
                  'PROP'=>'add()',
                  'INLINE'=>'add ( image, TBitmap mask )',
                  );

$result[] = array(
                  'CAPTION'=>t('AddIcon'),
                  'PROP'=>'addIcon()',
                  'INLINE'=>'addIcon ( TIcon image )',
                  );

$result[] = array(
                  'CAPTION'=>t('AddImages'),
                  'PROP'=>'addImages()',
                  'INLINE'=>'addImages ( TCostumImageList value )',
                  );
$result[] = array(
                  'CAPTION'=>t('AddMasked'),
                  'PROP'=>'addMasked()',
                  'INLINE'=>'addMasked ( TBitmap image, TColor MaskColor )',
                  );
$result[] = array(
                  'CAPTION'=>t('Clear'),
                  'PROP'=>'clear()',
                  'INLINE'=>'clear ( void )',
                  );
$result[] = array(
                  'CAPTION'=>t('Draw'),
                  'PROP'=>'draw()',
                  'INLINE'=>'draw ( TControlCanvas canvas, x, y, int index, enabled )',
                  );
$result[] = array(
                  'CAPTION'=>t('FileLoad'),
                  'PROP'=>'fileLoad()',
                  'INLINE'=>'fileLoad ( TResType restype, string name, TColor maskcolor )',
                  );
$result[] = array(
                  'CAPTION'=>t('GetBitmap'),
                  'PROP'=>'getBitmap()',
                  'INLINE'=>'getBitmap ( int index, TBitmap image )',
                  );
$result[] = array(
                  'CAPTION'=>t('Getkon'),
                  'PROP'=>'getKon()',
                  'INLINE'=>'getKon ( int index, TIcon image )',
                  );
$result[] = array(
                  'CAPTION'=>t('GetImages'),
                  'PROP'=>'getImages()',
                  'INLINE'=>'getImages ( int index, image, TBitmap mask )',
                  );
$result[] = array(
                  'CAPTION'=>t('Insert'),
                  'PROP'=>'insert()',
                  'INLINE'=>'insert ( int index, image, TBitmap mask )',
                  );
$result[] = array(
                  'CAPTION'=>t('InsertIcon'),
                  'PROP'=>'insertIcon()',
                  'INLINE'=>'insertIcon ( int index, TIcon image )',
                  );				  
return $result;
