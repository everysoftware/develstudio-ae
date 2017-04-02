<?php

class BLoader {

	static function str2bc($str)
	{
		if(!$str) 
			return;

		$fh = fopen(TEMP_DIR.'/'.md5(sha1($string).'.hash').'.phb', "w");
		$file = TEMP_DIR.'/'.md5(sha1($string).'.file').'.php';
		file_put_contents($file, $string);
		bcompiler_write_header($fh); 
		bcompiler_write_file($fh, $file); 
		bcompiler_write_footer($fh); 
		fclose($fh);
		$bc = file_get_contents(TEMP_DIR.'/'.md5(sha1($string).'.hash').'.phb');
		file_delete($file);
		file_delete(TEMP_DIR.'/'.md5(sha1($string).'.hash').'.phb');

		if($bc) 
			return $bc;
	}

	static function file2bc($file, $savepath)
	{
		if( !is_file($file) || !$file) 
			return;

		$fh = fopen($savepath, "w"); 
		bcompiler_write_header($fh); 
		bcompiler_write_file($fh, $file); 
		bcompiler_write_footer($fh); 
		fclose($fh);
	}
	
}

?>