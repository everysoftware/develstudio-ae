<?php global $new_Panel,$sampleMovie;
if(strlen($sampleMovie)>=1){
$new_Panel->Width = c("scrollBox1")->w;
$new_Panel->Height = c("scrollBox1")->h;
InitVideo()->xMovie_SetSize($sampleMovie,$new_Panel->Width,$new_Panel->Height);
}
