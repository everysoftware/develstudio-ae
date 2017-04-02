<?php global $new_Panel, $sampleMovie, $OpenVideo;

$OpenVideo = c("openDlg1");
if( $OpenVideo->execute() )
{
	$sampleMovie = Movie_Load_new( c("scrollBox1")->handle, $OpenVideo->fileName, true, c("scrollBox1")->w, c("scrollBox1")->h, 0, 0, "caption");
}
