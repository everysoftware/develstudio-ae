<?php

// обработка файла Bcompiler'om
function write_phb($php, $phb=false)
{
	if(!$phb)
		$phb = dirname($php).'/'.basenameNoExt($php).'.phb';

	$fh = fopen($phb, "w");
	bcompiler_write_header($fh);
	bcompiler_write_file($fh, $php);
	bcompiler_write_footer($fh);
	fclose($fh);
}

function get_w($obj)
{
	return get_x($obj) + $obj->w;
}
function get_h($obj)
{
	return get_y($obj) + $obj->h;
}
function get_x($obj)
{
    $res = $obj->x;
	while($obj->parent){
		$obj = $obj->parent;
		if($obj->x)
		{
			$res += $obj->x;
		};
	}
	
	return $res;
}

function get_y($obj)
{
    $res = $obj->y;
	while($obj->parent){
		$obj = $obj->parent;
		if($obj->y){	
			$res += $obj->y;	
		};
	}
	return $res;
}

function is_on_obj($obj2, $obj1)
{
	$x1 = get_x($obj1);
	$x2 = get_x($obj2);
	$y1 = get_y($obj1);
	$y2 = get_y($obj2);
	
	$mx = $x1 + $obj1->w; $my = $y1 + $obj1->h;
	if($x2<=$mx and $x2>=$x1 and $y2<=$my and $y2>=$y1){ 
		return true; 
	} else { 
		return; 
	}
}

function hex2bin($hex)
{ 
   for($i=0;$i<strlen($hex);$i++) $bin .= str_pad( decbin(hexdec($hex{$i})), 4, '0', STR_PAD_LEFT ); 
      return $bin; 
} 

//Функция для получения цвета пикселя с экрана
function GetPixel($x=false, $y=false, $frame=false)
{
	
		if(!$frame){
			if(!$x){$x = cursor_pos_x();};	if(!$y){$y = cursor_pos_y();};
			$im = imagegrabscreen();
		}else{
			if(!$x){$x = cursor_pos_x() - $frame->x;};	if(!$y){$y = cursor_pos_y() - $frame->y;};
			$im = imagegrabwindow($frame->handle);
		}
		
		$col = imagecolorat($im, $x, $y);
		$icol = imagecolorexact($im, $col & 0xFF, ($col >> 8) & 0xFF, ($col >> 16) & 0xFF);
	return $icol;
}

?>