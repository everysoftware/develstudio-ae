<?php 

global $cam,$lit,$cub;


    if (b3d::bbKeyDown(200))
       b3d::bbMoveEntity($cub,0,0,0.1);
    if (b3d::bbKeyDown(208))
       b3d::bbMoveEntity($cub,0,0,-0.1);
    if (b3d::bbKeyDown(203))
       b3d::bbTurnEntity($cub,0,1,0, 0);
    if (b3d::bbKeyDown(205))
       b3d::bbTurnEntity($cub,0,-1,0, 0);


    b3d::bbUpdateWorld(1);
    b3d::bbRenderWorld(1);
    b3d::bbText( 80,0,'П Е Р Е М Е Щ Е Н И Е  С Т Р Е Л К А М И ', 0, 0);
    b3d::bbText( 80,400,'Здоровье -  100%', 0,0 );
     b3d::bbText( 80,430,'Патроны 50\250', 0,0);
    b3d::bbFlip(1);
