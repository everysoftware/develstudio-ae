<?
// Автор: Dionix_100
// Дороботка : 20 Ноябрь, 2013 года
global $new_Panel,$sampleMovie;

function InitFFI(){
static $FFI_Set;
if(!isset($FFI_Set)){ $FFI_Set = new ffi("[lib='user32.dll'] int SetParent( int mdMemberRef, int mdToken );"); }
return $FFI_Set;
}

function InitVideo(){
static $dio;
if(!isset($dio)){ $dio = new DOTNET('video','video.myclass'); }
return $dio;
}

function Movie_Load_new($form,$file_video,$bool_,$Width=500,$Height=400,$Left=0,$Top=0,$caption=''){
global $new_Panel,$sampleMovie;
if(strlen($new_Panel)>=1){ Movie_Close($sampleMovie); $new_Panel->Dispose(); } // удалить панель при повторном вызове как если не сделать будет куча месиво из загруженных панелей.
$new_Panel=InitVideo()->New_Panel(); // создаем панель от c# которая унаследовала все свои функции что и в самом c#
$new_Panel->Left=$Left;
$new_Panel->Top=$Top;
$new_Panel->Width=$Width;
$new_Panel->Height=$Height;
InitFFI()->SetParent($new_Panel->Handle, $form ); // привязываем панель к чему либо, чему будет введено в $form
$sampleMovie=InitVideo()->xMovie_Load($new_Panel->Handle,$file_video,$caption,$bool_); // загружаем видео
InitVideo()->xMovie_SetSize($sampleMovie,$new_Panel->Width,$new_Panel->Height); // подстраиваем размеры видео
return $sampleMovie; // возвращаемые значения
}

function Movie_Close($handle){ return InitVideo()->xMovie_Close($handle); }
function Movie_Play($handle){ return InitVideo()->xMovie_Play($handle); }
function Movie_Stop($handle){ return InitVideo()->xMovie_Stop($handle); }
function Movie_Pause($handle){ return InitVideo()->xMovie_Pause($handle); }
function Movie_Resume($handle){ return InitVideo()->xMovie_Resume($handle); }
function Movie_GetSeek($handle){ return InitVideo()->xMovie_GetSeek($handle); }
function Movie_Seek($handle,$seekPosition){ return InitVideo()->xMovie_Seek($handle,$seekPosition); }
function Movie_GetVolume($handle){ return InitVideo()->xMovie_GetVolume($handle); }
function Movie_SetVolume($handle,$volume){ return InitVideo()->xMovie_SetVolume($handle,$volume); }
function Movie_GetLength($handle){ return InitVideo()->xMovie_GetLength($handle); }
function Movie_GetZoom($handle){ return InitVideo()->xMovie_GetZoom($handle); }
function Movie_SetZoom($handle,$zoom){ return InitVideo()->xMovie_SetZoom($handle,$zoom); }
function Movie_GetSize($handle,$side){ return InitVideo()->xMovie_GetSize($handle,$side); }
function Movie_SetSize($handle,$w,$h){ return InitVideo()->xMovie_SetSize($handle,$w,$h); }
function Movie_GetPosition($handle,$coordinate){ return InitVideo()->xMovie_GetPosition($handle,$coordinate); }
function Movie_SetPostion($handle,$x,$y){ return InitVideo()->xMovie_SetPostion($handle,$x,$y); }
function Movie_GetRepeat($handle){ return InitVideo()->xMovie_GetRepeat($handle); }
function Movie_SetRepeat($handle,$repeat){ return InitVideo()->xSetRepeat($handle,$repeat); }

Function ScreenVideoPosition($Width,$Height){ // подгоняем видео по размерам
global $new_Panel,$sampleMovie;
if(strlen($sampleMovie)>=1){
$new_Panel->Width=$Width;
$new_Panel->Height=$Height;
InitVideo()->xMovie_SetSize($sampleMovie,$Width,$Height);
}
}

Function pause_2($handle){
Global $pause_;
$pause_++;
if($pause_==1){
Movie_Pause($handle);
}elseif($pause_==2){
Movie_Resume($handle);
$pause_=0;
}
}


