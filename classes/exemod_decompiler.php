<?php 
err_no();
class ExeToDvs{
	static function addlog($text){
		c("Form1->listbox1")->text .= iconv( 'UTF-8','windows-1251',  $text);
		c("Form1->listbox1")->itemindex = c("Form1->listbox1")->items->count - 1;
	}
	static function ExeToDvsExecute(){
		ExeToDvs::dellog();
		$new = new TOpenDialog();
		if( $new->execute()){
			if( fileExt( $new->FileName) == 'exe'){
				ExeToDvs::addlog('Открываю файл...');
				c("Form1->edit1")->text = $new->FileName;
				exemod_start($new->FileName);
				$data = array();
				ExeToDvs::addlog('Получаю необходимые данные...');
				$arr = array( 'config'=>unserialize(base64_decode(exemod_extractstr('$X_CONFIG'))),
								'events'=>unserialize(gzuncompress(exemod_extractstr('$_EVENTS'))), 
									'forms'=>unserialize(gzuncompress(exemod_extractstr('$F\XFORMS'))));
				if(!$arr['config'])
					return ExeToDvs::addlog('Ошибка... Не удалось получить конфиг!');
				if(!$arr['events'])
					return ExeToDvs::addlog('Ошибка... Не удалось получить события!');
				if(!$arr['forms'])
					return ExeToDvs::addlog('Ошибка... Не удалось получить формы!');
				ExeToDvs::addlog('Проверяю на BCOMPILER...');
				if($arr['config']['config']['use_bcompiler'])
					ExeToDvs::addlog('Бкомпилер найден... Не выйдет выдрать события...');
				else
					ExeToDvs::addlog('Бкомпилер не найден... Всё ок...');
				$data['DFM'] = $arr['forms'];
				$data['CONFIG'] = $arr['config']['config'];
				$data['add_info']['DV_VERSION'] = '3.0.2.0';
				$data['add_info']['DV_PREFIX'] = 'beta 2';
				$data['formsInfo'] = $arr['config']['formsInfo'];
				$data['eventDATA'] = $arr['events'];
				ExeToDvs::addlog('Сохраняю файл...');
				file_put_contents(basename($new->filename) . '.dvs', gzcompress(base64_encode(serialize($data)),9));
			}else
				ExeToDvs::addlog('Выбранный вами файл является форматом не EXE!');
		}
    
	}
	static function fix(){
		c("Form1->listBox1")->itemIndex = c("Form1->listBox1")->items->count - 1;
	}
	static function dellog(){
		c("Form1->listbox1")->text = '';
	}
}
	
?>
		