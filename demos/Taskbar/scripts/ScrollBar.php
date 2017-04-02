<?php
define('BtnPlus', 1);
define('BtnMinus', 2);

function WinTaskbarCreate() {
	global $Taskbar;
	
	try {
		$Taskbar = new TWinTaskbar();
		$Taskbar->ProgressState = TBPF_INDETERMINATE;
		$Taskbar->OnWMCommand = 'OnWMCommand';
		

		$BaseThumbButton = new TThumbButtonArray;

		$BtnPlus = new TThumbButton;
		$BtnPlus->iId = BtnPlus;
		$BtnPlus->dwMask = THB_ICON | THB_TOOLTIP | THB_FLAGS;
		$BtnPlus->dwFlags =  THBF_ENABLED ;
		$BtnPlus->szTip = 'Плюс';
		$BtnPlus->Icon = 'plus.ico';

		$BtnMinus = new TThumbButton;
		$BtnMinus->iId = BtnMinus;
		$BtnMinus->dwMask = THB_ICON | THB_TOOLTIP | THB_FLAGS;
		$BtnMinus->dwFlags =  THBF_ENABLED ;
		$BtnMinus->szTip = 'Минус';
		$BtnMinus->Icon = 'Minus.ico';
		
		$BaseThumbButton->add($BtnMinus, $BtnPlus);
	
		$Taskbar->ThumbBarAddButtons($BaseThumbButton);
	} catch (TWinTaskBarException $e) {
		messageDlg($e->getMessage(), mtError, MB_OK);
	}
}

function OnWMCommand($Self, $wParam) {
    switch($wParam) {
        case BtnPlus:
            if($Self->position < $Self->MaxPosition) {
                $Self->Position += 25;
            } else {
                pre( $Self->Position );
            }
			c("Form1")->caption = $Self->Position;
			c("combobox1")->items->selected = $Self->ProgressStateText;
        break;
        case BtnMinus:
            if($Self->position > 0) {
                $Self->Position -= 25;
            } else {
                pre( $Self->Position );
            }
			c("Form1")->caption = $Self->Position;
			
			c("combobox1")->items->selected = $Self->ProgressStateText;
        break;
    }
}