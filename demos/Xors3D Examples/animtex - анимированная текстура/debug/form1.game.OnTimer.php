<?php global $frame, $cube, $anim_tex;

#======================================== основной цикличный код программы
if(xWinMessage("WM_CLOSE") or xKeyDown(KEY_ESCAPE)){
    $self->enable = false;
    xDestroyRenderWindow();
    return;
}

// кадры
$frame < 38 ? $frame += 0.6 : $frame = 0;

// наложение кадра текстуры на куб
xEntityTexture($cube, $anim_tex, $frame);

// поворот куба
$pitch = 0;
$yaw   = 0;
$roll  = 0;

if(xKeyDown(208)) $pitch = -1;
if(xKeyDown(200)) $pitch =  1;
if(xKeyDown(203)) $yaw   = -1;
if(xKeyDown(205)) $yaw   =  1;
if(xKeyDown(45))  $roll  = -1;
if(xKeyDown(44))  $roll  =  1;
xTurnEntity($cube, $pitch, $yaw, $roll);

// отрисовывает изображения с камер в буфера
xRenderWorld();

// вывод служебной информации
xColor(0, 0, 0);
xText(10, 10, "Up|Down|Left|Right|Z|X - rotate cube " );
xText(10, 30, "FPS: ".xGetFPS());
xText(10, 50, "Frame: ".$frame);

// вывод изображения из буфера
xFlip();
