<?

//------------
function Ultimate3d($fullscreen,$form,$caption){
if($fullscreen==0){
InitUltimate3D($form->handle,0, 0, $form->w, $form->h, 32, 1.0, 0.0, 0, $caption);
}else{
$form->h=$SCREEN->height;
$form->w=$SCREEN->width;
InitUltimate3D($form->handle,0, 0, $form->w, $form->h, 32, 1.0, 0.0, 0, $caption);
$form->formStyle = fsStayOnTop;
$form->borderStyle = bsNone;
}
}

//--------------------------------------


function keyboard_check($key){
Global $form;
for($i=0;$i<0xff;$i++){
$return = 0;
if(get_key_state($i) < 0){
if($i==1 && $key=='MOUSE_LEFT'){return $return = 1;break;}
if($i==2 && $key=='MOUSE_RIGHT'){return $return = 1;break;}
if($i==27 && $key=='ESC'){return $return = 1;break;}
if($i==162 || $i==163 && $key=='Ctrl'){return $return = 1;break;}
if($i==112 && $key=='F1'){return $return = 1;break;}
if($i==113 && $key=='F2'){return $return = 1;break;}
if($i==114 && $key=='F3'){return $return = 1;break;}
if($i==115 && $key=='F4'){return $return = 1;break;}
if($i==116 && $key=='F5'){return $return = 1;break;}
if($i==117 && $key=='F6'){return $return = 1;break;}
if($i==118 && $key=='F7'){return $return = 1;break;}
if($i==119 && $key=='F8'){return $return = 1;break;}
if($i==120 && $key=='F9'){return $return = 1;break;}
if($i==121 && $key=='F10'){return $return = 1;break;}
if($i==122 && $key=='F11'){return $return = 1;break;}
if($i==123 && $key=='F12'){return $return = 1;break;}
if($i==192 && $key=='`'){return $return = 1;break;}
if($i==48 && $key=='0'){return $return = 1;break;}
if($i==49 && $key=='1'){return $return = 1;break;}
if($i==50 && $key=='2'){return $return = 1;break;}
if($i==51 && $key=='3'){return $return = 1;break;}
if($i==52 && $key=='4'){return $return = 1;break;}
if($i==53 && $key=='5'){return $return = 1;break;}
if($i==54 && $key=='6'){return $return = 1;break;}
if($i==55 && $key=='7'){return $return = 1;break;}
if($i==56 && $key=='8'){return $return = 1;break;}
if($i==57 && $key=='9'){return $return = 1;break;}
if($i==189 && $key=='-'){return $return = 1;break;}
if($i==187 && $key=='='){return $return = 1;break;}
if($i==8 && $key=='Backspace'){return $return = 1;break;}
if($i==9 && $key=='Tab'){return $return = 1;break;}
if($i==20 && $key=='CapsLock'){return $return = 1;break;}
if($i==164 && $key=='Alt'){return $return = 1;break;}
if($i==32 && $key=='Space'){return $return = 1;break;}
if($i==165 && $key=='AltGr'){return $return = 1;break;}
if($i==160 || $i==161 && $key=='Shift'){return $return = 1;break;}
if($i==13 && $key=='Enter'){return $return = 1;break;}
if($i==81 && $key=='Q'){return $return = 1;break;}
if($i==65 && $key=='A'){return $return = 1;break;}
if($i==90 && $key=='Z'){return $return = 1;break;}
if($i==87 && $key=='W'){return $return = 1;break;}
if($i==83 && $key=='S'){return $return = 1;break;}
if($i==88 && $key=='X'){return $return = 1;break;}
if($i==69 && $key=='E'){return $return = 1;break;}
if($i==68 && $key=='D'){return $return = 1;break;}
if($i==67 && $key=='C'){return $return = 1;break;}
if($i==82 && $key=='R'){return $return = 1;break;}
if($i==70 && $key=='F'){return $return = 1;break;}
if($i==86 && $key=='V'){return $return = 1;break;}
if($i==84 && $key=='T'){return $return = 1;break;}
if($i==71 && $key=='G'){return $return = 1;break;}
if($i==66 && $key=='B'){return $return = 1;break;}
if($i==89 && $key=='Y'){return $return = 1;break;}
if($i==72 && $key=='H'){return $return = 1;break;}
if($i==78 && $key=='N'){return $return = 1;break;}
if($i==85 && $key=='U'){return $return = 1;break;}
if($i==74 && $key=='J'){return $return = 1;break;}
if($i==77 && $key=='M'){return $return = 1;break;}
if($i==73 && $key=='I'){return $return = 1;break;}
if($i==75 && $key=='K'){return $return = 1;break;}
if($i==188 && $key==','){return $return = 1;break;}
if($i==79 && $key=='O'){return $return = 1;break;}
if($i==76 && $key=='L'){return $return = 1;break;}
if($i==80 && $key=='P'){return $return = 1;break;}
if($i==190 && $key=="."){return $return = 1;break;}
if($i==186 && $key==";"){return $return = 1;break;}
if($i==191 && $key=="/"){return $return = 1;break;}
if($i==191 && $key=="."){return $return = 1;break;}
if($i==219 && $key=="["){return $return = 1;break;}
if($i==221 && $key=="]"){return $return = 1;break;}
if($i==44 && $key=='PrintScreenSysRq'){return $return = 1;break;}
if($i==145 && $key=='ScrollLock'){return $return = 1;break;}
if($i==19 && $key=='PauseBreak'){return $return = 1;break;}
if($i==45 && $key=='lnsert'){return $return = 1;break;}
if($i==46 || $i==110 && $key=='Delete'){return $return = 1;break;}
if($i==46 || $i==110 && $key=='Del'){return $return = 1;break;}
/*
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
if($i== && $key==''){return $return = 1;break;}
*/
}
}
return $return;
}


//-------------

class Camera{
var $u3d_type=15;
var $x=0;
var $y=0;
var $z=0;
var $rotx=0;
var $roty=0;
var $rotz=0;
var $view=140;
var $min_range=2;
var $max_range=10000;
var $height=60;
var $number=0;
var $v_top=0;
var $actual_aspect=0;
var $render_target=0;
var $v_left=0;
var $v_width=1280;
var $v_height=1024;
var $rotx0;
var $roty0;
var $speed=5;//Скорость камеры
var $xprevious2;
var $yprevious2;
var $zprevious2;
var $falling_speed_previous;
var $falling_speed=1;
var $X1,$Y1,$Z1,$X2,$Y2,$Z2,$ScalingX,$ScalingY,$ScalingZ,$free_position;//это нужно для Столковений
var $minimal_level_distance=13;//distance to objekt



function auto_control(){
global $SCREEN,$form;
$this->rotx0+=(GetMousePositionY()-$SCREEN->height/2)*1/4;
if($this->rotx0<-80){$this->rotx0=-80;}
if($this->rotx0>80){$this->rotx0=80;}
$this->roty0+=(GetMousePositionX()-$SCREEN->width/2)*1/4;


$this->xprevious2=$this->x; 
$this->yprevious2=$this->y;
//Применение Гравитации
$this->zprevious2=$this->z;
$this->falling_speed_previous=$this->falling_speed;
$this->falling_speed-=1;//графитация
$this->z+=$this->falling_speed;
//end
$this->rotx=$this->rotx0;
$this->roty=$this->roty0;
$this->Move(0,$this->roty+90,keyboard_check('D')*$this->speed-keyboard_check('A')*$this->speed);
$this->Move(0,$this->roty,keyboard_check('W')*$this->speed-keyboard_check('S')*$this->speed);



//Применение столковения
$this->ScalX=$this->minimal_level_distance;
$this->ScalY=$this->ScalX;
$this->ScalZ=($this->height+2)/2;
$this->X1=$this->xprevious2;
$this->Y1=$this->yprevious2;
$this->Z1=$this->zprevious2+$this->ScalZ;
$this->X2=$this->x;
$this->Y2=$this->y;
$this->Z2=$this->z+$this->ScalZ;

//Возвращение позыции
$this->free_position=AttemptMoveToPosition(-1,-1,$this->X1,$this->Y1,$this->Z1,$this->X2,$this->Y2,$this->Z2,0,0,0,$this->ScalX,$this->ScalY,$this->ScalZ,-1);
$this->x=GetVector($this->free_position,1);
$this->y=GetVector($this->free_position,2);
$this->z=GetVector($this->free_position,3)-$this->ScalZ;
ReleaseVector($this->free_position);
$this->falling_speed=min(max(0,$this->falling_speed+0.01),$this->z-$this->zprevious2);
//end

SetMousePosition($SCREEN->width/2,$SCREEN->height/2);

$this->MoveCamera();
}


function Move($argument0,$argument1,$argument2){
$this->x+=sin(DegToRad($argument1))*cos(DegToRad($argument0))*$argument2;
$this->y+=cos(DegToRad($argument1))*cos(DegToRad($argument0))*$argument2;
$this->z-=sin(DegToRad($argument0))*$argument2;
}
function MoveCamera(){
UpdateCameraTransformation($this->number,$this->x,$this->y,$this->z+$this->height,$this->rotx,$this->roty,$this->rotz);
UpdateCameraProjection($this->number,$this->min_range,$this->max_range,$this->view,$this->v_left,$this->v_top,$this->v_width,$this->v_height,$this->actual_aspect,$this->render_target);
}
}

//-------------------------

class Model{
var $x = 0;
var $y = 0;
var $z = 0;
var $rotx = 0;
var $roty = 0;
var $rotz = 0;
var $u3d_index=0;
var $file='';
var $xprevious2=-123;
var $yprevious2=-123;
var $zprevious=-123;
var $rotxprevious=-123;
var $rotyprevious=-123;
var $rotzprevious=-123;
var $scalx=1;
var $scalxprevious=-123;
var $scaly=1;
var $scalyprevious=-123;
var $scalz=1;
var $scalzprevious=-123;
var $texture=0;
var $textureprevious=-123;
var $frame=1;
var $frameprevious=-123;
var $first_frame=0;
var $first_frameprevious=-123;
var $last_frame=0;
var $last_frameprevious=-123;
var $password="";
var $u3d_type=1;

function SetObjectSolidity($kamen,$visible){
SetObjectSolidity($this->u3d_index,$this->u3d_type,$kamen,$visible);
}

function LoadMesh($file,$password){
$this->u3d_index=LoadMesh($file,$password);
$this->file=$file;
$this->password=$password;
}
function Move($argument0,$argument1,$argument2){
$this->x+=sin(DegToRad($argument1))*cos(DegToRad($argument0))*$argument2;
$this->y+=cos(DegToRad($argument1))*cos(DegToRad($argument0))*$argument2;
$this->z-=sin(DegToRad($argument0))*$argument2;
}


function Step(){
if($this->u3d_type==1){
if($this->textureprevious!=$this->texture ||$this->xprevious2!=$this->x ||$this->yprevious2!=$this->y ||$this->zprevious!=$this->z ||$this->rotxprevious!=$this->rotx ||$this->rotyprevious!=$this->roty ||$this->rotzprevious!=$this->rotz ||$this->scalxprevious!=$this->scalx ||$this->scalyprevious!=$this->scaly ||$this->scalzprevious!=$this->scalz){
        ModelStep($this->u3d_index,$this->x,$this->y,$this->z,$this->rotx,$this->roty,$this->rotz,$this->scalx,$this->scaly,$this->scalz,$this->texture);
        $this->textureprevious=$this->texture;
        $this->xprevious2=$this->x;
        $this->yprevious2=$this->y;
        $this->zprevious=$this->z;
        $this->rotxprevious=$this->rotx;
        $this->rotyprevious=$this->roty;
        $this->rotzprevious=$this->rotz;
        $this->scalxprevious=$this->scalx;
        $this->scalyprevious=$this->scaly;
        $this->scalzprevious=$this->scalz;
    }
    if($this->frameprevious!=$this->frame ||$this->first_frameprevious!=$this->first_frame ||$this->last_frameprevious!=$this->last_frame){
        ModelSetFrame($this->u3d_index,$this->frame,$this->first_frame,$this->last_frame);
        
        $this->frameprevious=$this->frame;
        $this->first_frameprevious=$this->first_frame;
        $this->last_frameprevious=$this->last_frame;
    }
}
else if($this->u3d_type>=2 && $this->u3d_type<=4){
   if($this->rprevious!=r
     ||$this->gprevious!=g
     ||$this->bprevious!=b
     ||$this->spec_rprevious!=spec_r
     ||$this->spec_gprevious!=spec_g
     ||$this->spec_bprevious!=spec_b
     ||$this->xprevious2!=x
     ||$this->yprevious2!=y
     ||$this->zprevious!=z
     ||$this->rotxprevious!=rotx
     ||$this->rotyprevious!=roty
     ||$this->rangeprevious!=range
     ||$this->degprevious!=deg){
	 
        TransmitDouble($this->spec_r,$this->spec_g,$this->spec_b,0,0,0,0,0,0,0,0);
        LightStep($this->u3d_index,$this->r,$this->g,$this->b,$this->x,$this->y,$this->z,$this->rotx,$this->roty,$this->range,$this->deg);
       
        $this->rprevious=r;
        $this->gprevious=g;
        $this->bprevious=b;
        $this->xprevious2=x;
        $this->yprevious2=y;
        $this->zprevious=z;
        $this->rotxprevious=rotx;
        $this->rotyprevious=roty;
        $this->rangeprevious=range;
        $this->degprevious=deg;
    }
}
else if($this->u3d_type>=7){
    if($this->textureprevious!=$this->texture
     ||$this->xprevious2!=$this->x
     ||$this->yprevious2!=$this->y
     ||$this->zprevious!=$this->z
     ||$this->rotxprevious!=$this->rotx
     ||$this->rotyprevious!=$this->roty
     ||$this->rotzprevious!=$this->rotz
     ||$this->scalxprevious!=$this->scalx
     ||$this->scalyprevious!=$this->scaly
     ||$this->scalzprevious!=$this->scalz){
	 

     
        TransformPrimitive($this->u3d_index,$this->texture,$this->x,$this->y,$this->z,$this->rotx,$this->roty,$this->rotz,$this->scalx,$this->scaly,$this->scalz);
        
        $this->textureprevious=$this->texture;
        $this->xprevious2=$this->x;
        $this->yprevious2=$this->y;
        $this->zprevious=$this->z;
        $this->rotxprevious=$this->rotx;
        $this->rotyprevious=$this->roty;
        $this->rotzprevious=$this->rotz;
        $this->scalxprevious=$this->scalx;
        $this->scalyprevious=$this->scaly;
        $this->scalzprevious=$this->scalz;
    }
}
}

}//Model

//-------------------------
//----- CreateCube --------
//-------------------------

class Cube{
var $texture=-1;
var $originx=0;
var $originy=0;
var $originz=0;
var $x=0;
var $y=0;
var $z=0;
var $rotx=0;
var $roty=0;
var $rotz=0;
var $scalx=1;
var $scaly=1;
var $scalz=1;
var $width=2;
var $height=2;
var $depth2=2;
var $subdivide_texture=0;
var $u3d_type=9;
var $u3d_index=0;
//--------------------
var $xprevious2=-123;
var $yprevious2=-123;
var $zprevious=-123;
var $rotxprevious=-123;
var $rotyprevious=-123;
var $rotzprevious=-123;
var $scalxprevious=-123;
var $scalyprevious=-123;
var $scalzprevious=-123;
var $texx1=0;
var $texy1=0;
var $texx2=1;
var $texy2=1;
var $partsx=1;
var $partsy=1;
var $textureprevious=-123;
var $texz1=0;
var $texz2=1;
var $partsz=1;
function CreateCube(){
TransmitDouble($this->partsx,$this->partsy,$this->partsz,$this->originx,$this->originy,$this->originz,0,0,0,0,0);
$this->u3d_index=CreateCube($this->width,$this->height,$this->depth2,$this->texture,$this->texx1,$this->texy1,$this->texz1,$this->texx2,$this->texy2,$this->texz2,$this->subdivide_texture);
}
function SetObjectSolidity($kamen,$visible){
SetObjectSolidity($this->u3d_index,$this->u3d_type,$kamen,$visible);
}
function Move($argument0,$argument1,$argument2){
$this->x+=sin(DegToRad($argument1))*cos(DegToRad($argument0))*$argument2;
$this->y+=cos(DegToRad($argument1))*cos(DegToRad($argument0))*$argument2;
$this->z-=sin(DegToRad($argument0))*$argument2;
}
function Step(){
if($this->u3d_type==1){
if($this->textureprevious!=$this->texture ||$this->xprevious2!=$this->x ||$this->yprevious2!=$this->y ||$this->zprevious!=$this->z ||$this->rotxprevious!=$this->rotx ||$this->rotyprevious!=$this->roty ||$this->rotzprevious!=$this->rotz ||$this->scalxprevious!=$this->scalx ||$this->scalyprevious!=$this->scaly ||$this->scalzprevious!=$this->scalz){
        ModelStep($this->u3d_index,$this->x,$this->y,$this->z,$this->rotx,$this->roty,$this->rotz,$this->scalx,$this->scaly,$this->scalz,$this->texture);
        $this->textureprevious=$this->texture;
        $this->xprevious2=$this->x;
        $this->yprevious2=$this->y;
        $this->zprevious=$this->z;
        $this->rotxprevious=$this->rotx;
        $this->rotyprevious=$this->roty;
        $this->rotzprevious=$this->rotz;
        $this->scalxprevious=$this->scalx;
        $this->scalyprevious=$this->scaly;
        $this->scalzprevious=$this->scalz;
    }
    if($this->frameprevious!=$this->frame ||$this->first_frameprevious!=$this->first_frame ||$this->last_frameprevious!=$this->last_frame){
        ModelSetFrame($this->u3d_index,$this->frame,$this->first_frame,$this->last_frame);
        
        $this->frameprevious=$this->frame;
        $this->first_frameprevious=$this->first_frame;
        $this->last_frameprevious=$this->last_frame;
    }
}
else if($this->u3d_type>=2 && $this->u3d_type<=4){
   if($this->rprevious!=r
     ||$this->gprevious!=g
     ||$this->bprevious!=b
     ||$this->spec_rprevious!=spec_r
     ||$this->spec_gprevious!=spec_g
     ||$this->spec_bprevious!=spec_b
     ||$this->xprevious2!=x
     ||$this->yprevious2!=y
     ||$this->zprevious!=z
     ||$this->rotxprevious!=rotx
     ||$this->rotyprevious!=roty
     ||$this->rangeprevious!=range
     ||$this->degprevious!=deg){
	 
        TransmitDouble($this->spec_r,$this->spec_g,$this->spec_b,0,0,0,0,0,0,0,0);
        LightStep($this->u3d_index,$this->r,$this->g,$this->b,$this->x,$this->y,$this->z,$this->rotx,$this->roty,$this->range,$this->deg);
       
        $this->rprevious=r;
        $this->gprevious=g;
        $this->bprevious=b;
        $this->xprevious2=x;
        $this->yprevious2=y;
        $this->zprevious=z;
        $this->rotxprevious=rotx;
        $this->rotyprevious=roty;
        $this->rangeprevious=range;
        $this->degprevious=deg;
    }
}
else if($this->u3d_type>=7){
	 

     
        TransformPrimitive($this->u3d_index,$this->texture,$this->x,$this->y,$this->z,$this->rotx,$this->roty,$this->rotz,$this->scalx,$this->scaly,$this->scalz);
        
        $this->textureprevious=$this->texture;
        $this->xprevious2=$this->x;
        $this->yprevious2=$this->y;
        $this->zprevious=$this->z;
        $this->rotxprevious=$this->rotx;
        $this->rotyprevious=$this->roty;
        $this->rotzprevious=$this->rotz;
        $this->scalxprevious=$this->scalx;
        $this->scalyprevious=$this->scaly;
        $this->scalzprevious=$this->scalz;
    
}
}//Step();
}//CreateCube





















//---------------------------------------------------------------------------------------
function AttemptMoveToPosition($argument0, $argument1, $argument2, $argument3, $argument4, $argument5, $argument6,$argument7,$argument8,$argument9,$argument10,$argument11,$argument12,$argument13,$argument14){
global $x_dll_3D;
TransmitDouble($argument2,$argument3,$argument4,$argument8,$argument9,$argument10,$argument11,$argument12,$argument13,0,0);
return $x_dll_3D->AttemptMoveToPosition_($argument0,-1,0,$argument5,$argument6,$argument7,$argument14);
}

//--------------------------------------------


//------------------- NEW

function InitUltimate3D($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10){
global $x_dll_3D;
$x_dll_3D = new DOTNET("dll","dll.myclass");
$x_dll_3D->InitUltimate3D_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10);
}

function TransmitString($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->TransmitString_($q_1, q_2); }
function TransmitDouble($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11 ){ global $x_dll_3D; return $x_dll_3D->TransmitDouble_( $q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11 ); }
function Cleanup(){ global $x_dll_3D; return $x_dll_3D->Cleanup_(); }
function GetSupportedPSVersion(){ global $x_dll_3D; return $x_dll_3D->GetSupportedPSVersion_(); }
function GetCubeMapSupport(){ global $x_dll_3D; return $x_dll_3D->GetCubeMapSupport_(); }
function GetSimultaneousTextureCount(){ global $x_dll_3D; return $x_dll_3D->GetSimultaneousTextureCount_(); }
function GetDrawnTriangleCount(){ global $x_dll_3D; return $x_dll_3D->GetDrawnTriangleCount_(); }
function GetDrawCallCount(){ global $x_dll_3D; return $x_dll_3D->GetDrawCallCount_(); }
function Render(){ global $x_dll_3D; return $x_dll_3D->Render_(); }
function Present(){ global $x_dll_3D; return $x_dll_3D->Present_(); }
function SetMipMapCount(){ global $x_dll_3D; return $x_dll_3D->SetMipMapCount_(); }

function SetTexturePath($q_1){ global $x_dll_3D; return $x_dll_3D->SetTexturePath_($q_1); }

function LoadTexture($index, $puth, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->LoadTexture_($index, $puth, $q_3, $q_4); }
function LoadHeightMap($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->LoadHeightMap_($q_1, $q_2, $q_3); }
function LoadCubeTexture($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->LoadCubeTexture_($q_1, $q_2, $q_3); }
function CreateTextureRenderTarget($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CreateTextureRenderTarget_($q_1, $q_2, $q_3); }
function CreateCubeTextureRenderTarget($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->CreateCubeTextureRenderTarget_($q_1, $q_2); }
function ReleaseTexture($q_1){ global $x_dll_3D; return $x_dll_3D->ReleaseTexture_($q_1); }
function LoadBackground($q_1){ global $x_dll_3D; return $x_dll_3D->LoadBackground_($q_1); }
function TransmitControllerInformation($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->TransmitControllerInformation_($q_1, $q_2, $q_3, $q_4); }
function SwitchView(){ global $x_dll_3D; return $x_dll_3D->SwitchView_(); }
function SetFilter($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->SetFilter_($q_1, $q_2); }
function SetMipMapFilter(){ global $x_dll_3D; return $x_dll_3D->SetMipMapFilter_($q_1, $q_2); }
function SwitchWireFrameMode($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SwitchWireFrameMode_($q_1, $q_2, $q_3); }
function SwitchAdditiveBlending($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SwitchAdditiveBlending_($q_1, $q_2, $q_3); }
function UpdateCameraTransformation($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->UpdateCameraTransformation_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function UpdateCameraProjection($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10){ global $x_dll_3D; return $x_dll_3D->UpdateCameraProjection_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10); }
function DestroyCamera_($q_1){ global $x_dll_3D; return $x_dll_3D->DestroyCamera_($q_1); }
function RenderToTexture($q_1){ global $x_dll_3D; return $x_dll_3D->RenderToTexture_($q_1); }
function RenderToCubeTexture($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8){ global $x_dll_3D; return $x_dll_3D->RenderToCubeTexture_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8); }
function SetOrtho($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetOrtho_($q_1, $q_2, $q_3, $q_4); }
function GetClippingPlaneSupport(){ global $x_dll_3D; return $x_dll_3D->GetClippingPlaneSupport_(); }
function SetClippingPlane($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->SetClippingPlane_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function SetObjectRoom($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetObjectRoom_($q_1, $q_2, $q_3); }
function CreatePortal($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8){ global $x_dll_3D; return $x_dll_3D->CreatePortal_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8); }
function SetPortal($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9){ global $x_dll_3D; return $x_dll_3D->SetPortal_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9); }
function OpenPortal($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->OpenPortal_($q_1, $q_2); }
function DestroyPortal($q_1){ global $x_dll_3D; return $x_dll_3D->DestroyPortal_($q_1); }
function SwitchPortalEngine($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->SwitchPortalEngine_($q_1, $q_2); }
function GetObjectRoom($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetObjectRoom_($q_1, $q_2); }
function GetRoomVisibility($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetRoomVisibility_($q_1, $q_2); }
function SetRoomVisibility($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetRoomVisibility_($q_1, $q_2, $q_3); }
function SetRoomVisibilityEnforcement($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetRoomVisibilityEnforcement_($q_1, $q_2, $q_3); }
function GetShadowSupport(){ global $x_dll_3D; return $x_dll_3D->GetShadowSupport(); }
function SwitchShadows($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->SwitchShadows_($q_1, $q_2); }
function SwitchShadowCasting($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SwitchShadowCasting_($q_1, $q_2, $q_3); }
function CreateShadowOptimizedGeometry($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CreateShadowOptimizedGeometry_($q_1, $q_2, $q_3); }
function SwitchShadowReceiving($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SwitchShadowReceiving_($q_1, $q_2, $q_3, $q_4); }
function CreatePostScreenShader($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->CreatePostScreenShader_($q_1, $q_2, $q_3, $q_4); }
function SetPSSTexture($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetPSSTexture_($q_1, $q_2, $q_3); }
function SetPSSFilter($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetPSSFilter_($q_1, $q_2, $q_3); }
function SetPSSVSConstant($q_1, $q_2, $q_3, $q_4, $q_5, $q_6){ global $x_dll_3D; return $x_dll_3D->SetPSSVSConstant_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6); }
function SetPSSPSConstant($q_1, $q_2, $q_3, $q_4, $q_5, $q_6){ global $x_dll_3D; return $x_dll_3D->SetPSSPSConstant_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6); }
function DestroyPostScreenShader($q_1){ global $x_dll_3D; return $x_dll_3D->DestroyPostScreenShader_($q_1); }
function SetMousePosition($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->SetMousePosition_($q_1, $q_2); }
function GetMousePositionX(){ global $x_dll_3D; return $x_dll_3D->GetMousePositionX_(); }
function GetMousePositionY(){ global $x_dll_3D; return $x_dll_3D->GetMousePositionY_(); }
function CreateWall($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10){ global $x_dll_3D; return $x_dll_3D->CreateWall_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10); }
function CreateFloor($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9){ global $x_dll_3D; return $x_dll_3D->CreateFloor_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9); }
function CreateCube($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11){ global $x_dll_3D; return $x_dll_3D->CreateCube_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11); }
function CreateBillboard($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11){ global $x_dll_3D; return $x_dll_3D->CreateBillboard_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11); }
function BeginPolygon($q_1){ global $x_dll_3D; return $x_dll_3D->BeginPolygon_($q_1); }
function AddVertex($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->AddVertex_($q_1, $q_2, $q_3, $q_4, $q_5); }
function CreatePolygon(){ global $x_dll_3D; return $x_dll_3D->CreatePolygon_(); }
function SetVertex($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->SetVertex_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function GetVertex($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->GetVertex_($q_1, $q_2, $q_3); }
function CreatePrimitiveFromModel($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CreatePrimitiveFromModel_($q_1, $q_2, $q_3); }
function TransformPrimitive($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11){ global $x_dll_3D; return $x_dll_3D->TransformPrimitive_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11); }
function SetMaterial($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->SetMaterial_($q_1, $q_2, $q_3, $q_4, $q_5); }
function SetMaterialEmissive($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetMaterialEmissive_($q_1, $q_2, $q_3, $q_4); }
function DestroyPrimitive($q_1){ global $x_dll_3D; return $x_dll_3D->DestroyPrimitive_($q_1); }
function ExportToU3DFile($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->ExportToU3DFile_($q_1, $q_2, $q_3, $q_4); }
function PreloadMesh($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->PreloadMesh_($q_1, $q_2); }
function ReleaseModel($q_1){ global $x_dll_3D; return $x_dll_3D->ReleaseModel_($q_1); }
function LoadMesh($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->LoadMesh_($q_1, $q_2); }
function CreateEmptyMesh($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CreateEmptyMesh_($q_1, $q_2, $q_3); }
function AddFrame($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->AddFrame_($q_1, $q_2, $q_3); }
function EnableVertexTweening_($q_1){ global $x_dll_3D; return $x_dll_3D->EnableVertexTweening_($q_1); }
function ModelStep($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11){ global $x_dll_3D; return $x_dll_3D->ModelStep_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11); }
function ModelSetFrame($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->ModelSetFrame_($q_1, $q_2, $q_3, $q_4); }
function GetCurrentFrame($q_1){ global $x_dll_3D; return $x_dll_3D->GetCurrentFrame_($q_1); }
function GetMaterialIndex($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetMaterialIndex_($q_1, $q_2); }
function GetModelMaterialCount($q_1){ global $x_dll_3D; return $x_dll_3D->GetModelMaterialCount_($q_1); }
function SetModelMaterial($q_1, $q_2, $q_3, $q_4, $q_5, $q_6){ global $x_dll_3D; return $x_dll_3D->SetModelMaterial_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6); }
function SetModelMaterialEmissive($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->SetModelMaterialEmissive_($q_1, $q_2, $q_3, $q_4, $q_5); }
function SetModelMaterialSpecular($q_1, $q_2, $q_3, $q_4, $q_5, $q_6){ global $x_dll_3D; return $x_dll_3D->SetModelMaterialSpecular_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6); }
function LoadMaterialEffect($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->LoadMaterialEffect_($q_1, $q_2, $q_3); }
function CreateMaterialVSEffect($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CreateMaterialVSEffect_($q_1, $q_2, $q_3); }
function SetMaterialEffectLightSource($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->SetMaterialEffectLightSource_($q_1, $q_2, $q_3, $q_4, $q_5); }
function SetMaterialEffectVSConstant($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->SetMaterialEffectVSConstant_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function SetMaterialEffectPSConstant($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->SetMaterialEffectPSConstant_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function SetMaterialStageTexture_($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetMaterialStageTexture_($q_1, $q_2, $q_3, $q_4); }
function SetMaterialStageTexCoord($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetMaterialStageTexCoord_($q_1, $q_2, $q_3, $q_4); }
function SetMaterialStageTextureOperation($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetMaterialStageTextureOperation_($q_1, $q_2, $q_3, $q_4); }
function SetMaterialEnvironmentMap($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetMaterialEnvironmentMap_($q_1, $q_2, $q_3); }
function SwitchAlphaBlending($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SwitchAlphaBlending_($q_1, $q_2, $q_3); }
function SwitchBackgroundMode($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->SwitchBackgroundMode_($q_1, $q_2); }
function RecalculateNormals($q_1){ global $x_dll_3D; return $x_dll_3D->RecalculateNormals_($q_1); }
function SmoothNormals($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->SmoothNormals_($q_1, $q_2); }
function AddInverseTangentSpaceMatrices($q_1){ global $x_dll_3D; return $x_dll_3D->AddInverseTangentSpaceMatrices_($q_1); }
function ApplyCelShading($q_1, $q_2, $q_3, $q_4, $q_5, $q_6){ global $x_dll_3D; return $x_dll_3D->ApplyCelShading_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6); }
function ApplyParallaxAndBumpMapping($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->ApplyParallaxAndBumpMapping_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function CreateLODChain($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11){ global $x_dll_3D; return $x_dll_3D->CreateLODChain_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11); }
function GetModelMeshCount($q_1){ global $x_dll_3D; return $x_dll_3D->GetModelMeshCount_($q_1); }
function GetLockedMeshVertexCount($q_1){ global $x_dll_3D; return $x_dll_3D->GetLockedMeshVertexCount_($q_1); }
function GetLockedMeshTriangleCount($q_1){ global $x_dll_3D; return $x_dll_3D->GetLockedMeshTriangleCount_($q_1); }
function AddTextureCoordinateSet($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->AddTextureCoordinateSet_($q_1, $q_2); }
function AddTextureCoordinateSetsFromModel($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->AddTextureCoordinateSetsFromModel_($q_1, $q_2, $q_3); }
function LockMesh($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->LockMesh_($q_1, $q_2, $q_3, $q_4, $q_5); }
function SetLockedMeshVertex($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetLockedMeshVertex_($q_1, $q_2, $q_3, $q_4); }
function GetLockedMeshVertex($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->GetLockedMeshVertex_($q_1, $q_2, $q_3); }
function SetLockedMeshTriangle($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->SetLockedMeshTriangle_($q_1, $q_2, $q_3, $q_4, $q_5); }
function GetLockedMeshTriangle($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->GetLockedMeshTriangle_($q_1, $q_2, $q_3); }
function SetLockedMeshTriangleMaterial($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetLockedMeshTriangleMaterial_($q_1, $q_2, $q_3); }
function GetLockedMeshTriangleMaterial($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetLockedMeshTriangleMaterial_($q_1, $q_2); }
function UnlockMesh($q_1){ global $x_dll_3D; return $x_dll_3D->UnlockMesh_($q_1); }
function GetBoneIndex($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetBoneIndex_($q_1, $q_2); }
function GetBoneCount($q_1){ global $x_dll_3D; return $x_dll_3D->GetBoneCount_($q_1); }
function GetBoneParent($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetBoneParent_($q_1, $q_2); }
function SetBoneRotation($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->SetBoneRotation_($q_1, $q_2, $q_3, $q_4, $q_5); }
function SetBoneFrame($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetBoneFrame_($q_1, $q_2, $q_3, $q_4); }
function StartPoseInterpolation($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->StartPoseInterpolation_($q_1, $q_2, $q_3); }
function CopyAnimation($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->CopyAnimation_($q_1, $q_2, $q_3, $q_4); }
function DestroyModel($q_1){ global $x_dll_3D; return $x_dll_3D->DestroyModel_($q_1); }
function SetObjectSolidity($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetObjectSolidity_($q_1, $q_2, $q_3, $q_4); }
function CheckSweptEllipsoidIntersection($q_1, $q_2, $q_3, $q_4, $q_5, $q_6){ global $x_dll_3D; return $x_dll_3D->CheckSweptEllipsoidIntersection_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6); }
function GetTriangleIntersectionCount(){ global $x_dll_3D; return $x_dll_3D->GetTriangleIntersectionCount_(); }
function GetIntersectionTime($q_1){ global $x_dll_3D; return $x_dll_3D->GetIntersectionTime_($q_1); }
function GetIntersectionPosition($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetIntersectionPosition_($q_1, $q_2); }
function GetIntersectedTriangleNormal($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetIntersectedTriangleNormal_($q_1, $q_2); }
function GetPushAwayVector($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetPushAwayVector_($q_1, $q_2); }
function CheckRayIntersection($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8){ global $x_dll_3D; return $x_dll_3D->CheckRayIntersection_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8); }
function CreateTerrain($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10){ global $x_dll_3D; return $x_dll_3D->CreateTerrain_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10); }
function AddTerrainTexture($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->AddTerrainTexture_($q_1, $q_2, $q_3, $q_4); }
function ApplyTerrainTextures($q_1){ global $x_dll_3D; return $x_dll_3D->ApplyTerrainTextures_($q_1); }
function GetTerrainHeightAtPosition($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->GetTerrainHeightAtPosition_($q_1, $q_2, $q_3); }
function GetTextureStrengthAtPosition($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->GetTextureStrengthAtPosition_($q_1, $q_2, $q_3, $q_4); }
function CalculateTerrainLightMap($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11){ global $x_dll_3D; return $x_dll_3D->CalculateTerrainLightMap_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11); }
function SetCustomTerrainLightMap($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->SetCustomTerrainLightMap_($q_1, $q_2); }
function DeformTerrain($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->DeformTerrain_($q_1, $q_2, $q_3, $q_4, $q_5); }
function SaveTerrainHeightMap($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->SaveTerrainHeightMap_($q_1, $q_2); }
function DestroyTerrain($q_1){ global $x_dll_3D; return $x_dll_3D->DestroyTerrain_($q_1); }
function CreateTerrainDecal($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->CreateTerrainDecal_($q_1, $q_2, $q_3, $q_4); }
function CreateParticleSystem(){ global $x_dll_3D; return $x_dll_3D->CreateParticleSystem_(); }
function ParticleSystemStep($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->ParticleSystemStep_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function SetParticleCount($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetParticleCount_($q_1, $q_2, $q_3, $q_4); }
function SetParticleLifetime($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetParticleLifetime_($q_1, $q_2, $q_3); }
function SetParticleOrigin($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8){ global $x_dll_3D; return $x_dll_3D->SetParticleOrigin_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8); }
function SetParticleVelocity($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->SetParticleVelocity_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function SetParticleAcceleration($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->SetParticleAcceleration_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function SetInitialCenterRepulsion($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetInitialCenterRepulsion_($q_1, $q_2, $q_3, $q_4); }
function SetInitialParticleColor($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9){ global $x_dll_3D; return $x_dll_3D->SetInitialParticleColor_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9); }
function SetFinalParticleColor($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9){ global $x_dll_3D; return $x_dll_3D->SetFinalParticleColor_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9); }
function SetParticleSizeDevelopment($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->SetParticleSizeDevelopment_($q_1, $q_2, $q_3, $q_4, $q_5); }
function SetParticleRotation($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->SetParticleRotation_($q_1, $q_2, $q_3, $q_4, $q_5); }
function AddGravityEmitter($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->AddGravityEmitter_($q_1, $q_2, $q_3, $q_4, $q_5); }
function SetGravityEmitter($q_1, $q_2, $q_3, $q_4, $q_5, $q_6){ global $x_dll_3D; return $x_dll_3D->SetGravityEmitter_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6); }
function AddModifier($q_1){ global $x_dll_3D; return $x_dll_3D->AddModifier_($q_1); }
function SetModifierEffectedArea($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetModifierEffectedArea_($q_1, $q_2, $q_3); }
function SetModifierLifetimeChange($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->SetModifierLifetimeChange_($q_1, $q_2, $q_3); }
function SetModifierVelocityChange($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8){ global $x_dll_3D; return $x_dll_3D->SetModifierVelocityChange_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8); }
function SetModifierAccelerationChange($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8){ global $x_dll_3D; return $x_dll_3D->SetModifierAccelerationChange_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8); }
function SetModifierNewFinalColor($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10){ global $x_dll_3D; return $x_dll_3D->SetModifierNewFinalColor_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10); }
function SetModifierNewFinalSize($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetModifierNewFinalSize_($q_1, $q_2, $q_3, $q_4); }
function DestroyParticleSystem_($q_1){ global $x_dll_3D; return $x_dll_3D->DestroyParticleSystem_($q_1); }
function SetFog($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->SetFog_($q_1, $q_2, $q_3, $q_4, $q_5); }
function SetAmbientLight($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetAmbientLight_($q_1, $q_2, $q_3, $q_4); }
function CreateDirectionalLight($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8){ global $x_dll_3D; return $x_dll_3D->CreateDirectionalLight_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8); }
function CreatePointLight($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10){ global $x_dll_3D; return $x_dll_3D->CreatePointLight_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10); }
function CreateSpotLight($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10){ global $x_dll_3D; return $x_dll_3D->CreateSpotLight_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10); }
function LightStep($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11){ global $x_dll_3D; return $x_dll_3D->LightStep_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11); }
function DestroyLightSource($q_1){ global $x_dll_3D; return $x_dll_3D->DestroyLightSource_($q_1); }
function SetFont($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->SetFont_($q_1, $q_2, $q_3, $q_4); }
function SetFontColor($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->SetFontColor_($q_1, $q_2, $q_3, $q_4, $q_5); }
function DrawTextU3D($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->DrawTextU3D_($q_1, $q_2, $q_3, $q_4); }
function DrawText3D($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->DrawText3D_($q_1, $q_2); }
function DrawTexture($q_1, $q_2, $q_3, $q_4, $q_5, $q_6){ global $x_dll_3D; return $x_dll_3D->DrawTexture($q_1, $q_2, $q_3, $q_4, $q_5, $q_6); }
function DrawTextureEx($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11){ global $x_dll_3D; return $x_dll_3D->DrawTextureEx_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10, $q_11); }
function TakeScreenshot($q_1){ global $x_dll_3D; return $x_dll_3D->TakeScreenshot_($q_1); }
function TakeScreenshotEx($q_1){ global $x_dll_3D; return $x_dll_3D->TakeScreenshotEx($q_1); }
function CoordToScreen($q_1, $q_2, $q_3, $q_4, $q_5){ global $x_dll_3D; return $x_dll_3D->CoordToScreen_($q_1, $q_2, $q_3, $q_4, $q_5); }
function ScreenCoordToVector($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->ScreenCoordToVector_($q_1, $q_2, $q_3, $q_4); }
function CheckBoundingBoxVisibility($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->CheckBoundingBoxVisibility_($q_1, $q_2, $q_3, $q_4); }
function CreateTranslationScalingMatrix($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7){ global $x_dll_3D; return $x_dll_3D->CreateTranslationScalingMatrix_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7); }
function CreateTransformationMatrix($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10){ global $x_dll_3D; return $x_dll_3D->CreateTransformationMatrix_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6, $q_7, $q_8, $q_9, $q_10); }
function GetBoneTransformationMatrix($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->GetBoneTransformationMatrix_($q_1, $q_2, $q_3); }
function GetMeshOcurrenceCount($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetMeshOcurrenceCount_($q_1, $q_2); }
function GetMeshOccurrenceTransformation($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->GetMeshOccurrenceTransformation_($q_1, $q_2, $q_3, $q_4); }
function UpdateSkeleton($q_1){ global $x_dll_3D; return $x_dll_3D->UpdateSkeleton_($q_1); }
function CopyMatrix($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->CopyMatrix_($q_1, $q_2); }
function TransformMatrix($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->TransformMatrix_($q_1, $q_2, $q_3); }
function InvertMatrix($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->InvertMatrix_($q_1, $q_2); }
function InterpolateMatrices($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->InterpolateMatrices_($q_1, $q_2, $q_3, $q_4); }
function GetMatrixEntry($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetMatrixEntry_($q_1, $q_2); }
function ReleaseMatrix($q_1){ global $x_dll_3D; return $x_dll_3D->ReleaseMatrix_($q_1); }
function GetRayTracingNormal($q_1){ global $x_dll_3D; return $x_dll_3D->GetRayTracingNormal_($q_1); }
function GetIntersectedMaterialIndex(){ global $x_dll_3D; return $x_dll_3D->GetIntersectedMaterialIndex_(); }
function CreateVector($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->CreateVector_($q_1, $q_2, $q_3, $q_4); }
function CreateDirectionVector($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CreateDirectionVector_($q_1, $q_2, $q_3); }
function CalculateVectorSum($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CalculateVectorSum_($q_1, $q_2, $q_3); }
function CalculateVectorDifference($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CalculateVectorDifference_($q_1, $q_2, $q_3); }
function CalculateVectorScalarProduct($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CalculateVectorScalarProduct_($q_1, $q_2, $q_3); }
function NormalizeVector($q_1){ global $x_dll_3D; return $x_dll_3D->NormalizeVector_($q_1); }
function CalculateVectorLength($q_1){ global $x_dll_3D; return $x_dll_3D->CalculateVectorLength_($q_1); }
function CalculateVectorLongitude($q_1){ global $x_dll_3D; return $x_dll_3D->CalculateVectorLongitude_($q_1); }
function CalculateVectorLatitude_($q_1){ global $x_dll_3D; return $x_dll_3D->CalculateVectorLatitude_($q_1); }
function TransformVector($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->TransformVector_($q_1, $q_2, $q_3); }
function TransformVectorEx($q_1, $q_2, $q_3, $q_4, $q_5, $q_6){ global $x_dll_3D; return $x_dll_3D->TransformVectorEx_($q_1, $q_2, $q_3, $q_4, $q_5, $q_6); }
function CalculateDotProduct_($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->CalculateDotProduct_($q_1, $q_2); }
function CalculateCrossProduct($q_1, $q_2, $q_3){ global $x_dll_3D; return $x_dll_3D->CalculateCrossProduct_($q_1, $q_2, $q_3); }
function ComputeMatrixTranslation($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->ComputeMatrixTranslation_($q_1, $q_2); }
function ComputeMatrixScaling($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->ComputeMatrixScaling_($q_1, $q_2); }
function ComputeMatrixRotationAngles($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->ComputeMatrixRotationAngles_($q_1, $q_2); }
function GetVector($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->GetVector_($q_1, $q_2); }
function ReleaseVector($q_1){ global $x_dll_3D; return $x_dll_3D->ReleaseVector_($q_1); }
function ClearMemory_SetProcessWorkingSetSize(){ global $x_dll_3D; return $x_dll_3D->ClearMemory_SetProcessWorkingSetSize(); }
function DegreeToRadian($q_1){ global $x_dll_3D; return $x_dll_3D->DegreeToRadian($q_1); }
function ConvertToBearing($q_1){ global $x_dll_3D; return $x_dll_3D->ConvertToBearing($q_1); }
function RadToDeg($q_1){ global $x_dll_3D; return $x_dll_3D->RadToDeg($q_1); }
function DegToRad($q_1){ global $x_dll_3D; return $x_dll_3D->DegToRad($q_1); }
function PointDistance($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->PointDistance($q_1, $q_2, $q_3, $q_4); }
function PointDirection($q_1, $q_2, $q_3, $q_4){ global $x_dll_3D; return $x_dll_3D->PointDirection($q_1, $q_2, $q_3, $q_4); }
function LengthDirY($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->LengthDirY($q_1, $q_2); }
function LengthDirX($q_1, $q_2){ global $x_dll_3D; return $x_dll_3D->LengthDirX($q_1, $q_2); }
function version_(){ global $x_dll_3D; return $x_dll_3D->version_(); }

?>