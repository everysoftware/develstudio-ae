<?
    /**
     * @name     VK4DS
     * @version  3.0.0 Beta
     * @author   DENFER (iC-Team)
     * @license  http://creativecommons.org/licenses/by-nc-sa/3.0/
     * @charset  WINDOWS-1251
     */

    Abstract Class __a
    {
        Static Function get($self){
            return TThread::get($self);
        }
        Static Function setCallBack($self,$res){
            $self = __a::get($self);
            $GLOBALS['__aCallBack'][$self->____name] = $res;
        }
        Static Function callAfter($self,$ms,$arg = null){       
            Timer::setInterval(Function($timer) use ($self,$arg){
                $self = __a::get($self);
                if($arg)
                    $self->____arg = $arg;
                if($GLOBALS['__aCallBack'][$self->____name])
                    __a::Call($self->____name,false,$self->____arg);            
                Timer::clearTimer($timer);
            },$ms);
        }
        Static Function resultAfter($self,$ms,$res){ 
            Timer::setInterval(Function($timer) use ($self,$res){
                $self = __a::get($self);
                $v = $GLOBALS['__aCallBack'][$self->____name];  
                if(!$v) return;
                $v($self,$res);
                Timer::clearTimer($timer);
            },$ms);
        }
        Static Function result($self,$res){ 
            $self = __a::get($self);
            $v = $GLOBALS['__aCallBack'][$self->____name];  
            if(!$v) return;
            $v($self,$res);
        }
        Static Function callEx($self,$arg = null){
            $self = __a::get($self);
            if($arg)
                $self->____arg = $arg;
            __a::Call($self->____name,false,$self->____arg);
        }
        Static Function Clear($self){
            $self = __a::get($self);
            unset($GLOBALS['__aCallBack'][$self->____name]);
        }
        Static Function syncResult($self,$name,$res){
            $v = $GLOBALS['__aCallBack'][$name];
            if($v)
                $v($self,$res);
        }
        Static Function threadCall($t){
            if(!$GLOBALS['THREAD_SELF']) return;
            $self = TThread::get($t);
            $res = call_user_func_array($self->____name, $self->____arg);
            sync('__a::syncResult',array($t,$self->____name,$res));
        }
        Static Function c($name,$callBack, $args = null){
            if($GLOBALS['THREAD_SELF']) return;
            if($callBack)
                $GLOBALS['__aCallBack'][$name] = $callBack; 
            $name = (string)$name;
            list($object, $method_name) = explode('::', $name);
            if((!Function_exists($name))&&(!method_exists($object, $method_name)))
                return false;
            $t = new TThread('__a::threadCall');        
            $t->____name = $name;
            $t->____arg = $args; 
            $t->resume(); 
            return true;
        }
    }

    Class Prototype
    {
        Protected $Override = true;
        
        Public Function __get($attribute)
        {
            $Func = Array($this,'get_'.$attribute);
            IF(is_callable($Func))
                return @call_user_func($Func);
            return null;
        }
        
        Public Function __set($attribute, $value)
        {
            $Func = Array($this,'set_'.$attribute);
            IF(is_callable($Func))
                return @call_user_func($Func, $value);
            IF($this->Override)
                return $this -> {$attribute} = $value;
            return null;
        }
        
        Public Function __setAll($value)
        {
            ForEach( (Object) $this As $Attribute => $__Value )
                IF( $Attribute != 'Override' )
                    $this -> {$Attribute} = $value;
        }
        
        Public Function Assign($Object)
        {
            ForEach( (Object) $this As $Attribute => $__Value )
                IF( $Attribute != 'Override' )
                    IF(is_array($Object))
                        IF(($Object[$Attribute]))
                            self::__set($Attribute, $Object [$Attribute]);
                    ELSEIF(is_object($Object))
                        IF(($Object->{$Attribute}))
                            self::__set($Attribute, $Object -> {$Attribute});
             return $this;
        }
        
        Public Function Dump()
        {
            $Dump = new self;
            return $Dump->Assign($this);
        }
        
        Public Function ToString()
        {
            $String = '';
            ForEach( (Object) $this As $Attribute => $Value )
                $String .= $Attribute.' = '.$Value."\r\n";
            return substr($String,0,strlen($String)-2);
        }
    }
    
    Class ReadOnly Extends Prototype
    {
        Public Function __set($attribute, $value){ IF(is_array($value)) IF(sizeof($value)>1) IF($value[0] === WRITABLE) return parent::__set($attribute,$value[1]); IF(isset($this->{$attribute})) return; IF($this->{$attribute} == null) parent::__set($attribute,$value); }
    }
    
    Class Event
    {
        Protected $Handle = Array();
        
        Public Function AddHandle($Function)
        {
            IF(is_callable($Function))
            {
                $this->Handle[] = $Function;
                return sizeof($this->Handle)-1;
            }
            return null;
        }
        
        Public Function RemoveHandle($Id)
        {
            IF(isset($this->Handle[$Id]))
                unset($this->Handle[$Id]);
        }
        
        Public Function Emit(){@call_user_func_array(array($this,'Call'), func_get_args());}
        Public Function Call()
        {
            ForEach( (Array) $this->Handle As $Function )
                IF(is_callable($Function))
                    @call_user_func_array($Function, func_get_args());
        }
    }
    
    DEFINE ( 'WRITABLE', 0xFF * 0xFA );
    
    DEFINE ( 'undefined', 0xFF * 0xFC );
    
    DEFINE ( 'DEFAULT_SESSION', 1 );
    DEFINE ( 'DEFAULT_APPID', 1968179 );
    
    Class Friend Extends ReadOnly
    {
        Protected $API = null;
        
        Public $uid;
        Public $first_name;
        Public $last_name;
        Public $nickname;
        Public $screen_name;
        Public $sex;
        Public $bdate;
        Public $city;
        Public $country;
        Public $timezone;
        Public $photo;
        Public $photo_medium;
        Public $photo_big;
        Public $has_mobile;
        Public $rate;
        Public $contacts;
        Public $education;
        Public $online;
        Public $counters;
        
        Public $OnUpdate;        
        
        Public $Fields = array('uid','first_name','last_name','nickname','screen_name',
                'sex','bdate','city','country','timezone',
                'photo','photo_medium','photo_big','has_mobile',
                'rate','contacts','education','online','counters');
        
        Public $OldState;
        Public $SaveOldState = true;
                
        Public Function __construct($id = null, VK4DS $API = null)
        {
            $this->OnUpdate = new Event;
            
            IF(!$API)
                $this->API = VK4DS::last();
            IF(!$this->API)
                throw new Exception('VK4DS Never declared before.');
            
            IF($id)
            {
                IF(is_string($id))
                    $this->screen_name = $id;
                ELSEIF(is_numeric($id))
                    $this->uid = $id;
                ELSE return;
                
                $this->Update();
            }
        }
        
        Public Function SendMessage($Message, $Title = undefined, $ResponseCallBack = null)
        {
            $this->API->c('messages.send', Array('uid'=>$this->id, 'message'=>$Message,'title'=>$Title),$ResponseCallBack);
        }
        
        Public Function get_id()
        {
            IF($this->uid)
                return $this->uid;
            ELSEIF($this->screen_name)
                return $this->screen_name;
            return null;
        }
        
        Public Function Update()
        {
            IF(!$this->API)
            {
                throw new Exception('VK4DS object is not valid');
                return null;
            }
            
            $id = $this->id;
            
            IF(!$id){ throw new Exception('Invalid friend id.'); return null; }
            
            $self = $this;
            
            IF($this->SaveOldState)
            {
                $this->OldState = new Friend;
                $this->OldState->Assign($self);
            }
            
            $this->API->c('users.get', array( 'uids' => $id, 'fields' => implode(',',$this->Fields)), 
            function($response)use($self)
            {
                IF(!$response['response']) return;
                $Counters = new Counters;
                $self->Assign($response['response'][0]);
                $Counters->Assign($response['response'][0]['counters']);
                $self->counters = $Counters;
                $self->OnUpdate->Call($self);
            });
        }
    }
    
    Class Counters Extends ReadOnly
    {
        Public $albums;
        Public $videos;
        Public $audios;
        Public $notes;
        Public $friends;
        Public $online_friends;
        Public $user_photos;
        Public $user_videos;
        Public $followers;
        Public $subscriptions;
    }
    
    Class Scope Extends Prototype
    {
        Protected $Override = false;
        
    	Public $Notify = false;
        Public $Friends = false;
        Public $Photos = false;
        Public $Audio = false;
        Public $Video = false;
        Public $Docs = false;
        Public $Notes = false;
        Public $Pages = false;
        Public $Offers = false;
        Public $Questions = false;
        Public $Wall = false;
        Public $Groups = false;
        Public $Messages = false;
        Public $Notifications = false;
        Public $Stats = false;
        Public $Ads = false;
        Public $Offline = false;
        Public $Nohttps = false;
        
        Public Function __construct($Fullaccess = false)
        {
            IF($Fullaccess)
                $this->FullAccess(true);                
        }
        
        Public Function FullAccess($state = true)
        {
            $this->__setAll($state);
            $this->Nohttps = false;
        }
        
        Public Function __ToString()
        {
            $String = '';
            ForEach( (Object) $this As $Attribute => $Value )
                IF($Value)
                    $String .= strtolower($Attribute).',';
            return substr($String,0,strlen($String)-1);
        }
    }
    
    Class AuthenticateData Extends ReadOnly
    {
        Public $access_token = null;
        Public $expires_in;
        Public $user_id;
        Public $secret;
        
        Public $Data;
                
        Public Function __construct($AuthenticateData)
        {
            $this->Data = $AuthenticateData;
            ForEach( (Array)Explode( '&', $AuthenticateData ) As $Items  )
            {
                $Item = Explode( '=', $Items );
                IF(sizeof($Item)>0)
                    IF(strlen($Item[0])>0)
                    {
                        $Key = $Item[0];
                        $Value = null;
                        IF(sizeof($Item)>1)
                            $Value = $Item[1];
                        $this->{$Key} = $Value;
                    }
            }
        }
    }
    
    Function VK4DS_Decode($input){return iconv('utf-8', 'cp1251', $input);}
    Function VK4DS_Encode($input){return iconv('cp1251', 'utf-8', $input);}
    
    
    Function UTF8_CP1251(&$value, $key){$value = VK4DS_Decode($value);}
    Function CP1251_UTF8(&$value, $key){$value = VK4DS_Encode($value);}
    
    Class VK4DS Extends ReadOnly
    {
        Public $SSL = false;
        Public $Session = '';
        
        Protected $AuthenticateData;
        Protected $Library;
        Protected $SessionFile = '';
        
        Public Function __construct($SessionId = DEFAULT_SESSION)
        {
            IF($SessionId !== null)
            {
                $this->Session = strtoupper( md5( json_encode($SessionId) ) );
                $this->SessionFile = sys_get_temp_dir().'\\VK4DS3_'. $this->Session . '.tmp';

                IF(file_exists($this->SessionFile))
                    $this->LoadSession();
            }
            
            IF(file_exists('VK4DS3.dll'))
                $this->Library = new DOTNET('VK4DS3', 'VK4DS3.Authentication');
            else
                throw new Exception('Library "VK4DS3.dll" not found.');
            
            $GLOBALS['VK4DS'][] = $this;
        }
                
        Public Static Function __BuildQuery($Array)
        {
            IF( !(sizeof($Array) > 0) ) return '';
            $Query = '';
            ForEach( (Array) $Array As $attribute => $value )
            {
                IF($value !== undefined)
                    $Query .= $attribute . '=' . urlencode( VK4DS_Encode($value) ) . '&';
            }
            return $Query;
        }
        
        Public Static Function __Send( $Request, $Signature = null, $SSL = false )
        {
            $Domain = 'api.vk.com';
            $RequestURL = $Domain.$Request;
            
            IF($SSL)
            {
            	$Protocol = 'https';
                $RequestURL = $Protocol.'://'.$RequestURL;
                $Curl = curl_init( $RequestURL );
                curl_setopt ( $Curl, CURLOPT_USERAGENT, "VK4DS3 HTTP Client" );
                curl_setopt ( $Curl, CURLOPT_SSL_VERIFYPEER, FALSE );
                curl_setopt ( $Curl, CURLOPT_RETURNTRANSFER, 1 );
                $Response = curl_exec ( $Curl );
                curl_close ( $Curl );
                return $Response;
            }
            ELSEIF($Signature)
            {
            	$Protocol = 'http';
                $RequestURL = $Protocol.'://'.$RequestURL.'&sig='.$Signature;
                return file_get_contents($RequestURL);
            }
            
            throw new Exception('Cant send web request: invalid signature');
            return null;
        }
        
        Public Function Call($Method, $Arguments = null, $CallBack = null){return $this->c($Method, $Arguments, $CallBack);}
        Public Function c($Method, $Arguments = null, $CallBack = null)
        {
            IF(!$Arguments) $Arguments = array();
            $Request = '/method/'.$Method.'?'.$this->__BuildQuery($Arguments).'access_token='.$this->AuthenticateData->access_token;
            
            $Signature = null;
            
            IF(!$this->SSL)
                $Signature = md5($Request.$this->AuthenticateData->secret);
            
            __a::c('VK4DS::__Send', function($self, $response) use ($CallBack)
            {
                IF($response)
                {
                    IF( is_callable($CallBack) )
                    {
                        $Object = json_decode( $response, true );
                        array_walk_recursive( $Object, 'UTF8_CP1251' );
                        call_user_func($CallBack, $Object);
                    }
                }
            }, Array($Request,$Signature,$this->SSL) );
        }
        
        Public Function get_IsAuthed()
        {
            return $this->AuthenticateData->access_token !== null;
        }
        
        Public Function ClearSession()
        {
            $Sessions = glob( sys_get_temp_dir().'\\VK4DS3_*.tmp' );
            ForEach( (Array) $Sessions As $SessionFile )
                @unlink($SessionFile);
        }
        
        Public Function SaveSession()
        {
            IF($this->SessionFile)
                return @file_put_contents($this->SessionFile, $this->AuthenticateData->Data);
            return false;
        }
        
        Public Function LoadSession()
        {
            IF($this->SessionFile)
                return $this->AuthenticateFromFile($this->SessionFile);
            return false;
        }
        
        Public Function AuthenticateFromFile($File)
        {
            IF(!file_exists($File)) throw new Exception('File "'.$File.'" not found.');
            $AuthenticateData = new AuthenticateData(@file_get_contents($File));
            IF($AuthenticateData->access_token)
            {
                $this->AuthenticateData = $AuthenticateData;
                return true;
            }
            return false;
        }
        
        
        Public Function Authenticate(Scope $Scope = null, $AppId = DEFAULT_APPID)
        {
            IF(!$Scope)
                $Scope = new Scope(true);
            IF(!$this->SSL)
                $Scope->Nohttps = true;
            IF($this->Library->Authenticate($AppId, $Scope->__ToString()))
            {
                $AuthenticateData = new AuthenticateData($this->Library->AuthenticateData);
                IF($AuthenticateData->access_token)
                {
                    $this->AuthenticateData = $AuthenticateData;
                    $this->SaveSession();
                    return true;
                }
            }
            
            return false;
        }
        
        Public Static Function instance($SessionId = DEFAULT_SESSION)
        {
            return new self($SessionId);
        }
        
        Public Static Function last()
        {
            IF(sizeof($GLOBALS['VK4DS']) > 0)
                return $GLOBALS['VK4DS'][ sizeof($GLOBALS['VK4DS'])-1 ];
            return null;
        }
    }