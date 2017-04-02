<?php global $Taskbar;

if($Taskbar->position > 0) {
    $Taskbar->Position -= 25;
    
    c("button2")->enabled = true;
}

$self->enabled = $Taskbar->position > 0;

c("Form1")->caption = $Taskbar->Position;

c("combobox1")->items->selected = $Taskbar->ProgressStateText;
