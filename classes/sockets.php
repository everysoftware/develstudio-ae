<?php

/*
	Class sockets from PHP Devel Studio 2.0 - 4.0
	Created #by KRypt0n_

    vk.com/technomindlp
    vk.com/hphp_convertation

	If you not gay do not copy and edit this class.

	version 0.1a

    Warning: when server is lag, use t_class!

    Example: 
    yadi.sk | https://yadi.sk/d/5MHiqI78wTaSE
    password: EnfestoStudioGroup
*/

class sockets
{
	public static function doConnect( $ip, $port, $connectID )
	{
		Global $server, $connectID;
		$server = $ip.':'.$port;
	}

	public static function doRead()
	{
		Global $server, $connectID;
        if( $server )
        {
    	   $socket_server = stream_socket_server('tcp://'.$server);
    	   while( $server )
    	   {
        	   $socket = stream_socket_accept( $socket_server, -1);
        	   while( $server )
        	   {
        		  if( $data = fread( $socket, 8192) )
                    {
                	   $arr = unserialize( $data );
                	   return $arr[md5($connectID)];
                    }
                }
        	   fclose( $socket);
    	   }
    	   fclose( $socket_server);
        }
        $tmp = $server;
        self::doTerminateConnection();
        $server = $tmp;
	}

	public static function doSend( $str )
	{
		Global $server, $connectID;
        if( $server )
        {
            $socket_client = stream_socket_client('tcp://'.$server);
            if( !$socket_client )
            {
                fclose( $socket_client);
            }
                else
            {
                fwrite( $socket_client, serialize( array( md5($connectID) => $str ) ) );
            }
            fclose( $socket_client);
        }
	}

    public static function doTerminateConnection()
    {
        Global $server;
        $server = '';
    }
}

?>