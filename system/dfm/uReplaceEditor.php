<?php

class ev_fmReplaceEditor_spButton1 {
	
	function onClick(){
		
		$register = c('fmReplaceEditor->checkbox1')->checked;
		$match = c('fmReplaceEditor->checkbox2')->checked;
		$one = c('fmReplaceEditor->edit1')->text;
		$two = c('fmReplaceEditor->edit2')->text;
		$memo = c('fmPHPEditor->memo');
		
		if($register)
		{
			if(!$match)
			{
				$memo->text = str_replace($one, $two, $memo->text);
			}
		} else {
			if(!$match)
				$memo->text = str_ireplace($one, $two, $memo->text);
		}
		if($match)
			$memo->text = preg_replace($one, $two, $memo->text);
		//pre(1);
	}
	
}

?>