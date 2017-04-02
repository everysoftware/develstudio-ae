<?php global $controllPosX, $controllPosY, $controllPosZ, $mouseSpeedX, $mouseSpeedY, $used_controller,
    $controlType, $selectMask, $deltaX, $deltaY, $deltaZ, $scaleXInit, $scaleYInit, $scaleZInit, $cube, $camera, $cameraspeed;

#======================================== основной цикличный код программы
if(xWinMessage("WM_CLOSE") or xKeyDown(KEY_ESCAPE)){
    $self->enable = false;
    xDestroyRenderWindow();
    xShowPointer();
    return;
}

xColor(100, 0, 0);
$mouseSpeedX = xMouseXSpeed();
$mouseSpeedY = xMouseYSpeed();

// camera control
if(xKeyDown(KEY_W)) xMoveEntity($camera,  0,  0,  $cameraspeed);
if(xKeyDown(KEY_S)) xMoveEntity($camera,  0,  0, -$cameraspeed);
if(xKeyDown(KEY_A)) xMoveEntity($camera, -$cameraspeed,  0,  0);
if(xKeyDown(KEY_D)) xMoveEntity($camera,  $cameraspeed,  0,  0);
if(xKeyHit(KEY_1))  $controlType = 0;
if(xKeyHit(KEY_2))  $controlType = 1;
if(xKeyHit(KEY_3))  $controlType = 2;

// render scene
xRenderWorld();

// draw grid
xDrawGrid(0, 0, 5, 100);

// draw gizmos
$x = xEntityX($cube);
$y = xEntityY($cube);
$z = xEntityZ($cube);

switch($controlType){
	case 0:  c("label1")->caption = 'x='.$x.' y='.$y.' z='.$z.' cam='.$camera;
		$mask = xCheckMovementGizmo($x, $y, $z, $camera, xMouseX(), xMouseY()); c("label1")->caption = '1';
		if(!xMouseDown(1)){
			$selectMask   = $mask;
			$controllPosX = $x;
			$controllPosY = $y;
			$controllPosZ = $z;  c("label1")->caption = '2';
		}
		xDrawMovementGizmo($x, $y, $z, $selectMask);  c("label1")->caption = '3';
		$used_controller = "Used move controler";
	break;
	case 1:
		$mask = xCheckRotationGizmo($x, $y, $z, $camera, xMouseX(), xMouseY());
		if(!xMouseDown(1)){
			$selectMask   = $mask;
			$controllPosX = $x;
			$controllPosY = $y;
			$controllPosZ = $z;
			$deltaX       = 0;
			$deltaY       = 0;
			$deltaZ       = 0;
		}
		xDrawRotationGizmo($x, $y, $z, $selectMask, $deltaX, $deltaY, $deltaZ);
		$used_controller = "Used rotate controler";
	break;
	case 2:
		$mask = xCheckScaleGizmo($x, $y, $z, $camera, xMouseX(), xMouseY());
		if(!xMouseDown(1)){
			$selectMask   = $mask;
			$controllPosX = $x;
			$controllPosY = $y;
			$controllPosZ = $z;
			$deltaX       = 1;
			$deltaY       = 1;
			$deltaZ       = 1;
			$scaleXInit   = xEntityScaleX($cube);
			$scaleYInit   = xEntityScaleY($cube);
			$scaleZInit   = xEntityScaleZ($cube);
		}
		xDrawScaleGizmo($x, $y, $z, $selectMask, $deltaX, $deltaY, $deltaZ);
		$used_controller = "Used scale controler";
	break;
	default: $used_controller = "";
}

c("label1")->caption = 'switch 2';
// object control
if(xMouseDown(1) && $selectMask != 0)
{
	$useX     = ($selectMask & 1) > 0;
	$useY     = ($selectMask & 2) > 0;
	$useZ     = ($selectMask & 4) > 0;
	$useG     = ($selectMask & 8) > 0;
	$factorX = 0.7 / xGraphicsWidth();
	$factorY = 0.7 / xGraphicsHeight();
	switch($controlType){
		// if movement gizmo is used
		case 0:
			// move controlled entity
			$dx   = $controllPosX - xEntityX($camera, true);
			$dy   = $controllPosY - xEntityY($camera, true);
			$dz   = $controllPosZ - xEntityZ($camera, true);
			$dist = sqrt($dx * $dx + $dy * $dy + $dz * $dz);
			// x-axis
			if($useX){
				$move = ComputeMove($camera, 10, 0, 0) * $factorX * $dist;
				xTranslateEntity($cube, $move, 0, 0, false);
			}
			// y-axis
			if($useY){
				$move = ComputeMove($camera, 0, 10, 0) * $factorY * $dist;
				xTranslateEntity($cube, 0, $move, 0, false);
			}
			// z-axis
			if($useZ){
				$move = ComputeMove($camera, 0, 0, 10) * $factorX * $dist;
				xTranslateEntity($cube, 0, 0, $move, false);
			}
		break;
		// if scaling gizmo is used
		case 2:
			// scale controlled entity
			$dx   = $controllPosX - xEntityX($camera, true);
			$dy   = $controllPosY - xEntityY($camera, true);
			$dz   = $controllPosZ - xEntityZ($camera, true);
			$dist = sqrt($dx * $dx + $dy * $dy + $dz * $dz);
			// x-axis
			if($useX){
				$move = ComputeMove($camera, 10, 0, 0) * $factorX * $dist;
				$deltaX     = $deltaX     + $move;
				$scaleXInit = $scaleXInit + $move;
				xScaleEntity($cube, $scaleXInit, $scaleYInit, $scaleZInit);
			}
			// y-axis
			if($useY){
				$move = ComputeMove($camera, 0, 10, 0) * $factorY * $dist;
				$deltaY     = $deltaY     + $move;
				$scaleYInit = $scaleYInit + $move;
				xScaleEntity($cube, $scaleXInit, $scaleYInit, $scaleZInit);
			}
			// z-axis
			if($useZ){
				$move = ComputeMove($camera, 0, 0, 10) * $factorX * $dist;
				$deltaZ     = $deltaZ     + $move;
				$scaleZInit = $scaleZInit + $move;
				xScaleEntity($cube, $scaleXInit, $scaleYInit, $scaleZInit);
			}
		break;
		// if rotation gizmo is used
		case 1:
			// rotate controlled entity
			// x-axis
			if($useX){
				$move = ComputeMove($camera, 0, -10, 0);
				$deltaX     = $deltaX + $move;
				xTurnEntity($cube, $move, 0, 0, true);
			}
			// y-axis
			if($useY){
				$move = ComputeMove($camera, -10, -10, 0);
				$deltaY     = $deltaY + $move;
				xTurnEntity($cube, 0, $move, 0, true);
			}
			// z-axis
			if($useZ){
				$move = ComputeMove($camera, -10, 0, 0);
				$deltaZ     = $deltaZ + $move;
				xTurnEntity($cube, 0, 0, $move, true);
			}
		break;
	}
}

// draw info
xText(10, 10, "Use WSAD to move camera around scene");
xText(10, 30, "Use 1, 2, 3 to change object controler");
xText(10, 50, $used_controller);

// switch back buffer
xFlip();
