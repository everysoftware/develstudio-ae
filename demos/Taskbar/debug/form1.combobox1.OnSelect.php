<?php global $Taskbar;
if($self->itemIndex <> -1 or $Taskbar->IsCreate())
    $Taskbar->ProgressStateText = $self->items->selected;

c("Form1")->caption = $Taskbar->Position;


if(($Taskbar->ProgressState == TBPF_NOPROGRESS) or ($Taskbar->ProgressState == TBPF_INDETERMINATE)) {
    c("button1")->enabled = true;
    c("button2")->enabled = true;
}
