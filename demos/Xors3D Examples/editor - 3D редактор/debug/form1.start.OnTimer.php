<?php global $controllPosX, $controllPosY, $controllPosZ, $mouseSpeedX, $mouseSpeedY, $used_controller,
    $controlType, $selectMask, $deltaX, $deltaY, $deltaZ, $scaleXInit, $scaleYInit, $scaleZInit, $cube, $camera, $cameraspeed;

#======================================== Запуск и настройка Xors3D
function ComputeMove($camera, $x, $y, $z){
    global $controllPosX, $controllPosY, $controllPosZ, $mouseSpeedX, $mouseSpeedY, $used_controller;
	if($mouseSpeedX == 0 && $mouseSpeedY == 0) return 0;
	// project axis on the screen
	xCameraProject($camera, $controllPosX, $controllPosY, $controllPosZ);
	$x1 = xProjectedX();
	$y1 = xProjectedY();
	xCameraProject($camera, $controllPosX + $x, $controllPosY + $y, $controllPosZ + $z);
	$x2 = xProjectedX();
	$y2 = xProjectedY();
	// compute angle between our vectors
	$dx1    = $x2 - $x1;
	$dy1    = $y2 - $y1;
	$dx2    = $mouseSpeedX;
	$dy2    = $mouseSpeedY;
	$len1   = sqrt($dx1 * $dx1 + $dy1 * $dy1);
	$len2   = sqrt($dx2 * $dx2 + $dy2 * $dy2);
	$angle  = acos(($dx1 * $dx2 + $dy1 * $dy2) / ($len1 * $len2));
	// compute distance
	$radii  = sqrt($dx2 * $dx2 + $dy2 * $dy2);
	// compute a new vector's x-component
	return $radii * cos($angle);
}
// setup maximum supported AntiAlias Type
xSetAntiAliasType(xGetMaxAntiAlias());

// set application's title
#xAppTitle("Editor sample");

// initialize graphics mode
xGraphics3D(800, 600, 32, false, true);
// enable antialiasing
xAntiAlias(true);
// create camera
$camera = xCreateCamera();
xCameraClsColor($camera, 192, 192, 192);
xPositionEntity($camera, 10,  10,  10);
// create light
$light = xCreateLight();
// create cube
$cube = xCreateCube();
xPointEntity($camera, $cube);
// loading logo from file
$logoTexture = xLoadTexture("data/logo.jpg");
// texture cube
xEntityTexture($cube, $logoTexture);

// gizmos' data
$controlType   = 0; /// 0 - move, 1 - rotate, 2 - scale
$selectMask    = 0;
$deltaX      = 1;
$deltaY      = 1;
$deltaZ      = 1;
$scaleXInit  = 1;
$scaleYInit  = 1;
$scaleZInit  = 1;
$cameraspeed = 0.4;

c("game")->enable = 1;
