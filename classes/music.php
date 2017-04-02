<?

/* Music by Resh DevelStudio.3dn.ru */

class music
{
public function play($url)
            {		
	$MediaPlayer    = NEW FFI("
        [lib='winmm.dll']
                sint32 mciSendStringA
                (
                        char    *lpszCommand,
                        char    *lpszReturnString,
                        uint32  cchReturn,
                        sint32  hwndCallback
                );
");				
			
							 
$MediaPlayer->mciSendStringA('close myFile', '', 0, 0);
$MediaPlayer->mciSendStringA('open "'.$url.'" alias myFile', '', 0, 0);
$MediaPlayer->mciSendStringA('play myFile', '', 0, 0);	 
	
	
	        }
public function stop()	
            {
		$MediaPlayer    = NEW FFI("
        [lib='winmm.dll']
                sint32 mciSendStringA
                (
                        char    *lpszCommand,
                        char    *lpszReturnString,
                        uint32  cchReturn,
                        sint32  hwndCallback
                );
");	
			
			
$MediaPlayer->mciSendStringA('close myFile', '', 0, 0);		
			
			}
			
public function status()
                   {
    	$MediaPlayer    = NEW FFI("
        [lib='winmm.dll']
                sint32 mciSendStringA
                (
                        char    *lpszCommand,
                        char    *lpszReturnString,
                        uint32  cchReturn,
                        sint32  hwndCallback
                );
");	


$status = $MediaPlayer->mciSendStringA('status myFile', '', 0, 0);
if( $status == '263' ){
$answer = 'Stop';
return $answer;
}
if( $status == '273' ){
$answer = 'Play';
return $answer;
}

}

}


?>