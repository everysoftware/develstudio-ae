<?php 
//Class for CyanogenMod
//by EverySoftware
function mycrypt($text, $key = "Jq96PiNZqB4p6sYz0a9pXjn6KufUI58TUQpQ9mMUp0UReuekyB"){


        $se = $text;
		$str = NULL; 

		while (strlen($key) < strlen($se)) {

			$key .= $key;
		}



		for ($i = 0; $i < strlen($se); $i++) {

			$str .= chr(ord($se[$i]) ^ ord($key[$i]));
		}


		return $text = $str;
		}
		

	?>
		