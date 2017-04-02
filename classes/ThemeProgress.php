<?php
class ThemeProgress{ static function setColor($progress, $color){ $ffi ="[lib='uxtheme.dll']
					long SetWindowTheme(
						uint32   hwnd,
						char    *pszSubAppName,
						char    *pszSubIdList
					);"; $set =new FFI($ffi); if(is_object($progress) and $progress instanceof TProgressBar){ $set->SetWindowTheme($progress->handle, '', ''); $progress->perform(0x0409, 0, $color); return 1; }return 0; }static function setColor_Background($progress, $color){ $ffi ="[lib='uxtheme.dll']
					long SetWindowTheme(
						uint32   hwnd,
						char    *pszSubAppName,
						char    *pszSubIdList
					);"; $set =new FFI($ffi); if(is_object($progress) and $progress instanceof TProgressBar){ $set->SetWindowTheme($progress->handle, '', ''); $progress->perform(0x2001, 0, $color); return 1; }return 0; }}?>