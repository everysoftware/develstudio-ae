object fmEdit: TForm
  Left = 10
  Top = 10
  HelpType = htKeyword
  HelpKeyword = 
    'AAAAAhQCEQVDTEFTUxEFVEZvcm0RBlBBUkFNUxQFEQhhdmlzaWJsZQURAXgGChEB' +
    'eQYKEQF3BrgRAWgGUA=='
  BorderIcons = []
  BorderStyle = bsToolWindow
  Caption = 'animtex'
  ClientHeight = 80
  ClientWidth = 184
  Color = clWhite
  Font.Charset = DEFAULT_CHARSET
  Font.Color = clWindowText
  Font.Height = -11
  Font.Name = 'Tahoma'
  Font.Style = []
  OldCreateOrder = False
  Position = poDesigned
  Visible = False
  PixelsPerInch = 96
  TextHeight = 13
  object combobox1: TComboBox
    Left = 8
    Top = 8
    Width = 168
    Height = 21
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEJVENvbWJvQm94EQZQQVJBTVMUBhEIYXZpc2libGUFEQhh' +
      'ZW5hYmxlZAURAXcMQFoAAAAAAAARAWgMAAAAAAAAAAARBnBhcmVudBcFVEZvcm0U' +
      'BhEKY2xhc3NfbmFtZQ4IEQ8AKgBfY29uc3RyYWludHMXEFRTaXplQ29uc3RyYWlu' +
      'dHMUAw4JDgsRBHNlbGYKBebmkBEIACoAcHJvcHMUABEHACoAaWNvbgARCAAqAF9m' +
      'b250AA4MCgH2pHAODRQCDgMFEQpwb3NpdGlvbmV4EQpwb0Rlc2lnbmVkEQtvbm1v' +
      'dXNlZG93bhEWbXlEZXNpZ246Om9iak1vdXNlRG93bg=='
    Style = csDropDownList
    ItemHeight = 13
    ItemIndex = 5
    TabOrder = 0
    Text = 'FLAGS_COLOR'
    Items.Strings = (
      'FLAGS_ALPHA'
      'FLAGS_ARBG16F'
      'FLAGS_ARBG32F'
      'FLAGS_CLAMPU'
      'FLAGS_CLAMPV'
      'FLAGS_COLOR'
      'FLAGS_CUBICENVMAP'
      'FLAGS_GR16F'
      'FLAGS_GR32F'
      'FLAGS_MASKED'
      'FLAGS_MIPMAPPED'
      'FLAGS_R32F'
      'FLAGS_SKIPCACHE'
      'FLAGS_SPHERICALENVMAP'
      'FLAGS_VOLUMETEXTURE  ')
  end
  object combobox2: TComboBox
    Left = 8
    Top = 32
    Width = 168
    Height = 21
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEJVENvbWJvQm94EQZQQVJBTVMUCBEIYXZpc2libGUFEQhh' +
      'ZW5hYmxlZAURAXcMQFoAAAAAAAARAWgMAAAAAAAAAAARBnBhcmVudBcFVEZvcm0U' +
      'BhEKY2xhc3NfbmFtZQ4IEQ8AKgBfY29uc3RyYWludHMXEFRTaXplQ29uc3RyYWlu' +
      'dHMUAw4JDgsRBHNlbGYKBebmkBEIACoAcHJvcHMUABEHACoAaWNvbgARCAAqAF9m' +
      'b250AA4MCgH2pHAODRQCDgMFEQpwb3NpdGlvbmV4EQpwb0Rlc2lnbmVkEQtvbm1v' +
      'dXNlZG93bhEWbXlEZXNpZ246Om9iak1vdXNlRG93bhEBeAYQEQF5BhA='
    Style = csDropDownList
    ItemHeight = 13
    ItemIndex = 3
    TabOrder = 1
    Text = 'TF_ANISOTROPIC'
    Items.Strings = (
      'TF_NONE'
      'TF_POINT'
      'TF_LINEAR'
      'TF_ANISOTROPIC'
      'TF_ANISOTROPICX4'
      'TF_ANISOTROPICX8'
      'TF_ANISOTROPICX16  ')
  end
  object checkbox1: TCheckBox
    Left = 8
    Top = 56
    Width = 168
    Height = 24
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEJVENoZWNrQm94EQZQQVJBTVMUBhEIYXZpc2libGUFEQhh' +
      'ZW5hYmxlZAURAXcMQGIAAAAAAAARAWgMQDgAAAAAAAARBnBhcmVudBcFVEZvcm0U' +
      'BhEKY2xhc3NfbmFtZQ4IEQ8AKgBfY29uc3RyYWludHMXEFRTaXplQ29uc3RyYWlu' +
      'dHMUAw4JDgsRBHNlbGYKBebmkBEIACoAcHJvcHMUABEHACoAaWNvbgARCAAqAF9m' +
      'b250AA4MCgH2pHAODRQCDgMFEQpwb3NpdGlvbmV4EQpwb0Rlc2lnbmVkEQR0ZXh0' +
      'EQvR4+vg5uji4O3o5Q=='
    Caption = #1057#1075#1083#1072#1078#1080#1074#1072#1085#1080#1077
    Checked = True
    State = cbChecked
    TabOrder = 4
  end
  object game: __TNoVisual
    Left = 104
    Top = 32
    Width = 25
    Height = 25
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEKVEZ1bmNUaW1lchEGUEFSQU1TFAwRCGF2aXNpYmxlBREI' +
      'c2hvd2hpbnQEEQpiYWNrZ3JvdW5kBgARCHByaW9yaXR5BgARCGludGVydmFsEQEx' +
      'EQZlbmFibGUEEQZwYXJlbnQXBVRGb3JtFAYRCmNsYXNzX25hbWUOCxEPACoAX2Nv' +
      'bnN0cmFpbnRzFxBUU2l6ZUNvbnN0cmFpbnRzFAMODA4OEQRzZWxmCgXm5pARCAAq' +
      'AHByb3BzFAARBwAqAGljb24AEQgAKgBfZm9udAAODwoB9qRwDhAUAg4DBREKcG9z' +
      'aXRpb25leBEKcG9EZXNpZ25lZBEEdGV4dA0RC29ubW91c2Vkb3duERZteURlc2ln' +
      'bjo6b2JqTW91c2VEb3duEQZyZXBlYXQFEQVsYWJlbA0RA29iag0='
    realWidth = 25
    realHeight = 25
  end
  object xors3d: __TNoVisual
    Left = 136
    Top = 32
    Width = 25
    Height = 25
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEHVFhvcnMzRBEGUEFSQU1TFAcRCGF2aXNpYmxlBREIc2hv' +
      'd2hpbnQEEQZwYXJlbnQXBVRGb3JtFAYRCmNsYXNzX25hbWUOBhEPACoAX2NvbnN0' +
      'cmFpbnRzFxBUU2l6ZUNvbnN0cmFpbnRzFAMOBw4JEQRzZWxmCghAXzARCAAqAHBy' +
      'b3BzFAARBwAqAGljb24AEQgAKgBfZm9udAAOCgoB9KRwDgsUAg4DBREKcG9zaXRp' +
      'b25leBEKcG9EZXNpZ25lZBEEdGV4dA0RC29ubW91c2Vkb3duERZteURlc2lnbjo6' +
      'b2JqTW91c2VEb3duEQVsYWJlbA0RA29iag0='
    realWidth = 25
    realHeight = 25
  end
  object start: __TNoVisual
    Left = 72
    Top = 32
    Width = 25
    Height = 25
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEKVEZ1bmNUaW1lchEGUEFSQU1TFAsRCGF2aXNpYmxlBREI' +
      'c2hvd2hpbnQEEQpiYWNrZ3JvdW5kBgARCHByaW9yaXR5BgARCGludGVydmFsEQEx' +
      'EQZlbmFibGUFEQZwYXJlbnQXBVRGb3JtFAYRCmNsYXNzX25hbWUOCxEPACoAX2Nv' +
      'bnN0cmFpbnRzFxBUU2l6ZUNvbnN0cmFpbnRzFAMODA4OEQRzZWxmCggqjYgRCAAq' +
      'AHByb3BzFAARBwAqAGljb24AEQgAKgBfZm9udAAODwoCBqRwDhAUAg4DBREKcG9z' +
      'aXRpb25leBEKcG9EZXNpZ25lZBEEdGV4dA0RC29ubW91c2Vkb3duERZteURlc2ln' +
      'bjo6b2JqTW91c2VEb3duEQVsYWJlbA0RA29iag0='
    realWidth = 25
    realHeight = 25
  end
end
