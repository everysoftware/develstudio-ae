<?php global $Taskbar;

if($Taskbar->position < $Taskbar->MaxPosition) {
    $Taskbar->Position += 25;
    
    c("button1")->enabled = true;
}

$self->enabled = $Taskbar->position < $Taskbar->MaxPosition;

c("Form1")->caption = $Taskbar->Position;

c("combobox1")->items->selected = $Taskbar->ProgressStateText;
