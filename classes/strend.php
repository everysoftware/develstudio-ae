<?

	Function strend($start,$end,$text){

		return str_replace(strstr(strstr($text,$start),$end),$end,strstr($text,$start));

	}

?>