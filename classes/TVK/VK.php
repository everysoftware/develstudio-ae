<?php
//forumrulez
//TVK 1.7 static
class VK
{
	static function Start()
	{
		global $dll, $access_token, $user_id;
		if($dll == false)
		{
			$dll = new DOTNET( "VK", "VK.Work" );
			$dll->Authenticate(2800712, 2079999);
			if($dll->AuthenticateData != false)
			{
				$ex = explode('=', $dll->AuthenticateData);
				$user_id = $ex[3];
				$ex = explode('&', $ex[1]);
				$access_token = $ex[0];
			}
		}
	}	
	
	static function Send($method, $param)
	{
		global $dll, $access_token;
		$get = $dll->get('https://api.vkontakte.ru/method/'.$method.'', ''.$param.'&access_token='.$access_token.'');
		return VK::Json_Decode_Ex($get);
	}
	static function Iconv_Ex($from,$to,$data)
	{
		if(is_scalar($data))
			return iconv($from,$to,$data);
		if(is_object($data))
			$data = (array)$data;
			foreach($data as $k => $v)
				$res[iconv($from,$to,$k)] = VK::Iconv_Ex($from,$to,$v);
			return $res;
	}

	static function Json_Decode_Ex($json)
	{
		return VK::Iconv_Ex('utf-8','cp1251//IGNORE', json_decode(iconv('cp1251','utf-8//IGNORE', $json)));
	}

	static function Json_Encode_Ex($data)
	{
		return json_encode(VK::Iconv_Ex('cp1251','utf-8//IGNORE',$data));
	}
	static function GetPath($sid)
	{
        return sys_get_temp_dir().'/'.strtoupper(md5($sid.'VK')).'.session';
    }
    static function Save($sid)
	{
		global $access_token, $user_id;
        $SessionFile = VK::GetPath($sid);
        file_put_contents( $SessionFile, json_encode( array('access_token'=>$access_token, 'expires_in'=> '0', 'user_id'=>$user_id) ) );
    }

    static function Load($sid)
	{
		global $access_token, $user_id, $dll;
		if($dll == false)
		{
			$dll = new DOTNET( "VK", "VK.Work" );
		}
        $SessionFile = VK::GetPath($sid);
        $config = json_decode(file_get_contents($SessionFile));
		$access_token = $config->access_token;
		$user_id = $config->user_id;
    }

    static function Exists($sid)
    {
        return file_exists(VK::GetPath($sid));
    }
	
	static function Delete($sid)
	{
		$session = VK::GetPath($sid);
		shell_exec('RunDll32.exe InetCpl.cpl,ClearMyTracksByProcess 2');
		unlink($session);
	}
}