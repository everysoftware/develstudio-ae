п»ї<?

$result = array();



$result[] = array(
                  'CAPTION'=>t('getInformation'),
                  'PROP'=>'getInformation()',
                  'INLINE'=>'getInformation ( void ) - получение информации о сетях.',
                  );

$result[] = array(
                  'CAPTION'=>t('networksList'),
                  'PROP'=>'networksList()',
                  'INLINE'=>'networksList ( void ) - получение списка доступных Wi-Fi сетей',
                  );

$result[] = array(
                  'CAPTION'=>t('connectNetwork'),
                  'PROP'=>'connectNetwork()',
                  'INLINE'=>'connectNetwork ($name) - подключиться к сети',
                  );


$result[] = array(
                  'CAPTION'=>t('disconnect'),
                  'PROP'=>'disconnect()',
                  'INLINE'=>'disconnect ( void ) - отключиться от сети',
                  );

$result[] = array(
                  'CAPTION'=>t('showInterface'),
                  'PROP'=>'showInterface()',
                  'INLINE'=>'showInterface ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('Connection'),
                  'PROP'=>'connection()',
                  'INLINE'=>'connection ( void ) - соединение',
                  );

$result[] = array(
                  'CAPTION'=>t('State'),
                  'PROP'=>'state()',
                  'INLINE'=>'state ( void ) - статус',
                  );

$result[] = array(
                  'CAPTION'=>t('cipher'),
                  'PROP'=>'cipher',
                  'INLINE'=>'cipher ( void ) - шифр',
                  );

$result[] = array(
                  'CAPTION'=>t('typeRadio'),
                  'PROP'=>'typeRadio',
                  'INLINE'=>'typeRadio ( void ) - тип радио',
                  );

$result[] = array(
                  'CAPTION'=>t('typeNetwork'),
                  'PROP'=>'typeNetwork',
                  'INLINE'=>'typeNetwork ( void ) - тип сети',
                  );

$result[] = array(
                  'CAPTION'=>t('receipt'),
                  'PROP'=>'receipt',
                  'INLINE'=>'receipt ( void ) - Скорость приёма (Мбит/с)',
                  );

$result[] = array(
                  'CAPTION'=>t('speedR'),
                  'PROP'=>'speedR',
                  'INLINE'=>'speedR ( void ) - Скорость передачи (Мбит/с)',
                  );
				  
$result[] = array(
                  'CAPTION'=>t('signal'),
                  'PROP'=>'signal',
                  'INLINE'=>'signal ( void ) - Сигнал',
                  );
$result[] = array(
                  'CAPTION'=>t('Free'),
                  'PROP'=>'free()',
                  'INLINE'=>'free ( void )',
                  );
return $result;