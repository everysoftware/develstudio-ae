<?php global $frame, $cube, $anim_tex;

#======================================== Запуск и настройка Xors3D
// инициализация
# xAppTitle("Animation texture");
xGraphics3D(800, 600, 32, false, true);
// сглаживание
xAntiAlias(true);
// режим фильтации текстур
xSetTextureFiltering(TF_ANISOTROPIC);
// камера
$camera = xCreateCamera();
xPositionEntity($camera, 0, 4, -120);
// свет
$light = xCreateLight();
xRotateEntity($light, -45, 0, 0);
// куб
$cube = xCreateCube();
// загрузка анимированной текстуры
xScaleEntity($cube, 20, 20, 20);
$anim_tex = xLoadAnimTexture("data/boomstrip.bmp", 0, 64, 64, 0, 39);
// цвет фона
xCameraClsColor($camera, 192, 192, 192);
// загрузка шрифта
xSetFont(xLoadFont("Tahoma", 10));

c("game")->enable = 1;
