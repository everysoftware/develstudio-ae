<?php 

if( strpos($url, 'file://') === false )
c("e_url")->text = iconv('utf-8', 'windows-1251', urldecode($url));
