object fmEdit: TForm
  Left = 10
  Top = 10
  HelpType = htKeyword
  HelpKeyword = 
    'AAAAAhQCEQVDTEFTUxEFVEZvcm0RBlBBUkFNUxQFEQhhdmlzaWJsZQURAXgGChEB' +
    'eQYKEQF3CAMgEQFoCAKY'
  BorderIcons = []
  BorderStyle = bsSizeable
  Caption = 'My Browser'
  ClientHeight = 600
  ClientWidth = 800
  Color = 15132390
  Font.Charset = DEFAULT_CHARSET
  Font.Color = clWindowText
  Font.Height = -11
  Font.Name = 'Tahoma'
  Font.Style = []
  OldCreateOrder = False
  Position = poDesigned
  Visible = False
  DesignSize = (
    800
    600)
  PixelsPerInch = 96
  TextHeight = 13
  object statusBar1: TStatusBar
    Left = 0
    Top = 576
    Width = 800
    Height = 24
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEKVFN0YXR1c0JhchEGUEFSQU1TFAcRCGF2aXNpYmxlBREI' +
      'YWVuYWJsZWQFEQF3DEBrAAAAAAAAEQFoDEA4AAAAAAAAEQZwYXJlbnQXBVRGb3Jt' +
      'FAYRCmNsYXNzX25hbWUOCBEPACoAX2NvbnN0cmFpbnRzFxBUU2l6ZUNvbnN0cmFp' +
      'bnRzFAMOCQ4LEQRzZWxmCgN81+gRCAAqAHByb3BzFAARBwAqAGljb24AEQgAKgBf' +
      'Zm9udAAODAoAySSADg0UAg4DBREKcG9zaXRpb25leBEKcG9EZXNpZ25lZBEEdGV4' +
      'dBEL0fLg8vPxIOHg8DERCndpbmNvbnRyb2wF'
    Font.Charset = DEFAULT_CHARSET
    Font.Color = clBtnText
    Font.Height = -11
    Font.Name = 'Tahoma'
    Font.Style = []
    Panels = <>
    SimplePanel = True
    UseSystemFont = False
    ExplicitTop = 615
    ExplicitWidth = 816
  end
  object panel1: TPanel
    Left = 0
    Top = 0
    Width = 800
    Height = 48
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEGVFBhbmVsEQZQQVJBTVMUBxEIYXZpc2libGUFEQhhZW5h' +
      'YmxlZAURAXcMQGIAAAAAAAARAWgMQFoAAAAAAAARBnBhcmVudBcFVEZvcm0UBhEK' +
      'Y2xhc3NfbmFtZQ4IEQ8AKgBfY29uc3RyYWludHMXEFRTaXplQ29uc3RyYWludHMU' +
      'Aw4JDgsRBHNlbGYKA3zX6BEIACoAcHJvcHMUABEHACoAaWNvbgARCAAqAF9mb250' +
      'AA4MCgDJJIAODRQCDgMFEQpwb3NpdGlvbmV4EQpwb0Rlc2lnbmVkEQR0ZXh0DREK' +
      'd2luY29udHJvbAU='
    Align = alTop
    TabOrder = 1
    ExplicitWidth = 816
    DesignSize = (
      800
      48)
    object b_left: TSpeedButton
      Left = 0
      Top = 0
      Width = 48
      Height = 48
      HelpType = htKeyword
      HelpKeyword = 
        'AAAAAhQCEQVDTEFTUxEMVFNwZWVkQnV0dG9uEQZQQVJBTVMUBhEIYXZpc2libGUF' +
        'EQhhZW5hYmxlZAQRAXcMQGIAAAAAAAARAWgMQEAAAAAAAAARBnBhcmVudBcGVFBh' +
        'bmVsFAURCmNsYXNzX25hbWUOCBEPACoAX2NvbnN0cmFpbnRzABEIACoAX2ZvbnQA' +
        'EQRzZWxmCgO6M3ARCAAqAHByb3BzFAARBHRleHQRDVNwZWVkIMrt7u/q4DE='
      Caption = '<'
      Font.Charset = RUSSIAN_CHARSET
      Font.Color = clWindowText
      Font.Height = -32
      Font.Name = 'Trebuchet MS'
      Font.Style = [fsBold]
      ParentFont = False
    end
    object b_right: TSpeedButton
      Left = 48
      Top = 8
      Width = 40
      Height = 32
      Hint = #1042#1087#1077#1088#1077#1076
      HelpType = htKeyword
      HelpKeyword = 
        'AAAAAhQCEQVDTEFTUxEMVFNwZWVkQnV0dG9uEQZQQVJBTVMUCBEIYXZpc2libGUF' +
        'EQhhZW5hYmxlZAQRAXcMQGIAAAAAAAARAWgMQEAAAAAAAAARBnBhcmVudBcGVFBh' +
        'bmVsFAURCmNsYXNzX25hbWUOCBEPACoAX2NvbnN0cmFpbnRzABEIACoAX2ZvbnQA' +
        'EQRzZWxmCgO6M3ARCAAqAHByb3BzFAARBHRleHQRDVNwZWVkIMrt7u/q4DERAXgG' +
        'EBEBeQYQ'
      Caption = '>'
      Font.Charset = RUSSIAN_CHARSET
      Font.Color = clWindowText
      Font.Height = -16
      Font.Name = 'Trebuchet MS'
      Font.Style = [fsBold]
      ParentFont = False
      ParentShowHint = False
      ShowHint = True
    end
    object b_Go: TSpeedButton
      Left = 648
      Top = 8
      Width = 144
      Height = 32
      HelpType = htKeyword
      HelpKeyword = 
        'AAAAAhQCEQVDTEFTUxEMVFNwZWVkQnV0dG9uEQZQQVJBTVMUBhEIYXZpc2libGUF' +
        'EQhhZW5hYmxlZAURAXcMQGIAAAAAAAARAWgMQEAAAAAAAAARBnBhcmVudBcGVFBh' +
        'bmVsFAURCmNsYXNzX25hbWUOCBEPACoAX2NvbnN0cmFpbnRzABEIACoAX2ZvbnQA' +
        'EQRzZWxmCgO6M3ARCAAqAHByb3BzFAARBHRleHQRDVNwZWVkIMrt7u/q4DM='
      Anchors = [akTop, akRight]
      Caption = 'Go'
      ExplicitLeft = 600
    end
    object e_url: TEdit
      Left = 96
      Top = 8
      Width = 544
      Height = 31
      HelpType = htKeyword
      HelpKeyword = 
        'AAAAAhQCEQVDTEFTUxEFVEVkaXQRBlBBUkFNUxQFEQhhdmlzaWJsZQURCGFlbmFi' +
        'bGVkBREBdwxAWgAAAAAAABEBaAwAAAAAAAAAABEGcGFyZW50FwZUUGFuZWwUBREK' +
        'Y2xhc3NfbmFtZQ4IEQ8AKgBfY29uc3RyYWludHMAEQgAKgBfZm9udAARBHNlbGYK' +
        'A7ozcBEIACoAcHJvcHMUAA=='
      Anchors = [akLeft, akTop, akRight]
      Font.Charset = DEFAULT_CHARSET
      Font.Color = clWindowText
      Font.Height = -19
      Font.Name = 'Tahoma'
      Font.Style = []
      ParentFont = False
      TabOrder = 0
      Text = 'http://develstudio.ru/'
      Alignment = taLeftJustify
      ColorOnEnter = clNone
      FontColorOnEnter = clNone
      TabOnEnter = False
      MarginLeft = 0
      MarginRight = 0
      ExplicitWidth = 560
    end
  end
  object b_stop: TBitBtn
    Left = 610
    Top = 10
    Width = 28
    Height = 27
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEHVEJpdEJ0bhEGUEFSQU1TFAgRCGF2aXNpYmxlBREIYWVu' +
      'YWJsZWQEEQF3EQIyOBEBaBECMjcRBnBhcmVudBcFVEZvcm0UBhEKY2xhc3NfbmFt' +
      'ZQ4KEQ8AKgBfY29uc3RyYWludHMXEFRTaXplQ29uc3RyYWludHMUAw4LDg0RBHNl' +
      'bGYKA3zX6BEIACoAcHJvcHMUABEHACoAaWNvbgARCAAqAF9mb250AA4OCgDJJIAO' +
      'DxQCDgMFEQpwb3NpdGlvbmV4EQpwb0Rlc2lnbmVkEQR0ZXh0EQfK7e7v6uAxEQF4' +
      'EQM1NjIRAXkRAjEw'
    Anchors = [akTop, akRight]
    Caption = 'X'
    TabOrder = 2
    ExplicitLeft = 626
  end
  object panel2: TPanel
    Left = 0
    Top = 48
    Width = 800
    Height = 528
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEGVFBhbmVsEQZQQVJBTVMUBxEIYXZpc2libGUFEQhhZW5h' +
      'YmxlZAURAXcMQGIAAAAAAAARAWgMQFoAAAAAAAARBnBhcmVudBcFVEZvcm0UBhEK' +
      'Y2xhc3NfbmFtZQ4IEQ8AKgBfY29uc3RyYWludHMXEFRTaXplQ29uc3RyYWludHMU' +
      'Aw4JDgsRBHNlbGYKA3YjkBEIACoAcHJvcHMUABEHACoAaWNvbgARCAAqAF9mb250' +
      'AA4MCgDJJIAODRQCDgMFEQpwb3NpdGlvbmV4EQpwb0Rlc2lnbmVkEQR0ZXh0DREK' +
      'd2luY29udHJvbAU='
    Align = alClient
    TabOrder = 6
    ExplicitWidth = 816
    ExplicitHeight = 567
    object chromium1: TScrollBox
      Left = 1
      Top = 1
      Width = 798
      Height = 526
      HelpType = htKeyword
      HelpKeyword = 
        'AAAAAhQCEQVDTEFTUxELVENocm9taXVtRXgRBlBBUkFNUxQGEQhhdmlzaWJsZQUR' +
        'CGFlbmFibGVkBREBdwxAcYAAAAAAABEBaAxAawAAAAAAABEGcGFyZW50FwVURm9y' +
        'bRQGEQpjbGFzc19uYW1lDggRDwAqAF9jb25zdHJhaW50cxcQVFNpemVDb25zdHJh' +
        'aW50cxQDDgkOCxEEc2VsZgoDfNfoEQgAKgBwcm9wcxQAEQcAKgBpY29uABEIACoA' +
        'X2ZvbnQADgwKAMkkgA4NFAIOAwURCnBvc2l0aW9uZXgRCnBvRGVzaWduZWQRBHRl' +
        'eHQRCUNocm9taXVtMQ=='
      Align = alClient
      AutoScroll = False
      BevelKind = bkFlat
      BorderStyle = bsNone
      Color = clWhite
      ParentColor = False
      TabOrder = 0
      ExplicitWidth = 814
      ExplicitHeight = 565
      DesignSize = (
        794
        522)
    end
  end
  object panel: TPanel
    Left = 2
    Top = 556
    Width = 18
    Height = 19
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEGVFBhbmVsEQZQQVJBTVMUCREIYXZpc2libGUFEQhhZW5h' +
      'YmxlZAURAXcRAjEwEQFoEQIxMREGcGFyZW50FwVURm9ybRQGEQpjbGFzc19uYW1l' +
      'DgoRDwAqAF9jb25zdHJhaW50cxcQVFNpemVDb25zdHJhaW50cxQDDgsODREEc2Vs' +
      'ZgoDdiOQEQgAKgBwcm9wcxQAEQcAKgBpY29uABEIACoAX2ZvbnQADg4KAMkkgA4P' +
      'FAIOAwURCnBvc2l0aW9uZXgRCnBvRGVzaWduZWQRBHRleHQNEQp3aW5jb250cm9s' +
      'BREBeBEBMhEBeREDNjIw'
    Anchors = [akLeft, akBottom]
    AutoSize = True
    BorderWidth = 2
    TabOrder = 3
    ExplicitTop = 595
    DesignSize = (
      18
      19)
    object tipUrl: TLabel
      Left = 3
      Top = 3
      Width = 12
      Height = 13
      HelpType = htKeyword
      HelpKeyword = 
        'AAAAAhQCEQVDTEFTUxEGVExhYmVsEQZQQVJBTVMUBhEIYXZpc2libGUFEQhhZW5h' +
        'YmxlZAURAXcMQFQAAAAAAAARAWgMQDgAAAAAAAARBnBhcmVudBcGVFBhbmVsFAUR' +
        'CmNsYXNzX25hbWUOCBEPACoAX2NvbnN0cmFpbnRzABEIACoAX2ZvbnQAEQRzZWxm' +
        'CgN6D2ARCAAqAHByb3BzFAARBHRleHQRBtLl6vHyMQ=='
      Anchors = [akLeft, akBottom]
      Caption = '...'
      Layout = tlCenter
    end
  end
  object openUrl: __TNoVisual
    Left = 648
    Top = 88
    Width = 25
    Height = 25
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEJVEZ1bmN0aW9uEQZQQVJBTVMUCREIYXZpc2libGUFEQhz' +
      'aG93aGludAQRCHByaW9yaXR5BgARCnRvcmVnaXN0ZXIFEQZwYXJlbnQXBVRGb3Jt' +
      'FAYRCmNsYXNzX25hbWUOCBEPACoAX2NvbnN0cmFpbnRzFxBUU2l6ZUNvbnN0cmFp' +
      'bnRzFAMOCQ4LEQRzZWxmCgN81+gRCAAqAHByb3BzFAARBwAqAGljb24AEQgAKgBf' +
      'Zm9udAAODAoAySSADg0UAg4DBREKcG9zaXRpb25leBEKcG9EZXNpZ25lZBEEdGV4' +
      'dA0RC29ubW91c2Vkb3duERZteURlc2lnbjo6b2JqTW91c2VEb3duEQVsYWJlbA0R' +
      'A29iag0='
    realWidth = 25
    realHeight = 25
  end
  object popupMenu: __TNoVisual
    Left = 592
    Top = 264
    Width = 25
    Height = 25
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEMVFBvcHVwTWVudUV4EQZQQVJBTVMUCREIYXZpc2libGUF' +
      'EQhzaG93aGludAQRBnBhcmVudBcFVEZvcm0UBhEKY2xhc3NfbmFtZQ4GEQ8AKgBf' +
      'Y29uc3RyYWludHMXEFRTaXplQ29uc3RyYWludHMUAw4HDgkRBHNlbGYKA1XfKBEI' +
      'ACoAcHJvcHMUABEHACoAaWNvbgARCAAqAF9mb250AA4KCgDNJ/AOCxQCDgMFEQpw' +
      'b3NpdGlvbmV4EQpwb0Rlc2lnbmVkEQR0ZXh0DRELb25tb3VzZWRvd24RFm15RGVz' +
      'aWduOjpvYmpNb3VzZURvd24RBnN0eWxlZAURBGRhdGERTFBhc3RlW2l0X3Bhc3Rl' +
      'LCxDdHJsK1YsXQ0KQ29weVtpdF9jb3B5LCxDdHJsK0MsXQ0KLVssLCxdDQpQcmlu' +
      'dFtpdF9wcmludCwsLF0RBWxhYmVsDREDb2JqDQ=='
    realWidth = 25
    realHeight = 25
  end
  object it_copy: __TNoVisual
    Left = 648
    Top = 144
    Width = 25
    Height = 25
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEJVEZ1bmN0aW9uEQZQQVJBTVMUCREIYXZpc2libGUFEQhz' +
      'aG93aGludAQRCHByaW9yaXR5BgARCnRvcmVnaXN0ZXIFEQZwYXJlbnQXBVRGb3Jt' +
      'FAYRCmNsYXNzX25hbWUOCBEPACoAX2NvbnN0cmFpbnRzFxBUU2l6ZUNvbnN0cmFp' +
      'bnRzFAMOCQ4LEQRzZWxmCgNV3ygRCAAqAHByb3BzFAARBwAqAGljb24AEQgAKgBf' +
      'Zm9udAAODAoAzSfwDg0UAg4DBREKcG9zaXRpb25leBEKcG9EZXNpZ25lZBEEdGV4' +
      'dA0RC29ubW91c2Vkb3duERZteURlc2lnbjo6b2JqTW91c2VEb3duEQVsYWJlbA0R' +
      'A29iag0='
    realWidth = 25
    realHeight = 25
  end
  object it_paste: __TNoVisual
    Left = 648
    Top = 200
    Width = 25
    Height = 25
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEJVEZ1bmN0aW9uEQZQQVJBTVMUCxEIYXZpc2libGUFEQhz' +
      'aG93aGludAQRCHByaW9yaXR5BgARCnRvcmVnaXN0ZXIFEQZwYXJlbnQXBVRGb3Jt' +
      'FAYRCmNsYXNzX25hbWUOCBEPACoAX2NvbnN0cmFpbnRzFxBUU2l6ZUNvbnN0cmFp' +
      'bnRzFAMOCQ4LEQRzZWxmCgNV3ygRCAAqAHByb3BzFAARBwAqAGljb24AEQgAKgBf' +
      'Zm9udAAODAoAzSfwDg0UAg4DBREKcG9zaXRpb25leBEKcG9EZXNpZ25lZBEEdGV4' +
      'dA0RC29ubW91c2Vkb3duERZteURlc2lnbjo6b2JqTW91c2VEb3duEQF4CAKQEQF5' +
      'BpgRBWxhYmVsDREDb2JqDQ=='
    realWidth = 25
    realHeight = 25
  end
  object it_print: __TNoVisual
    Left = 672
    Top = 264
    Width = 25
    Height = 25
    HelpType = htKeyword
    HelpKeyword = 
      'AAAAAhQCEQVDTEFTUxEJVEZ1bmN0aW9uEQZQQVJBTVMUCxEIYXZpc2libGUFEQhz' +
      'aG93aGludAQRCHByaW9yaXR5BgARCnRvcmVnaXN0ZXIFEQZwYXJlbnQXBVRGb3Jt' +
      'FAYRCmNsYXNzX25hbWUOCBEPACoAX2NvbnN0cmFpbnRzFxBUU2l6ZUNvbnN0cmFp' +
      'bnRzFAMOCQ4LEQRzZWxmCgNV3ygRCAAqAHByb3BzFAARBwAqAGljb24AEQgAKgBf' +
      'Zm9udAAODAoAzSfwDg0UAg4DBREKcG9zaXRpb25leBEKcG9EZXNpZ25lZBEEdGV4' +
      'dA0RC29ubW91c2Vkb3duERZteURlc2lnbjo6b2JqTW91c2VEb3duEQF4CAKYEQF5' +
      'BqARBWxhYmVsDREDb2JqDQ=='
    realWidth = 25
    realHeight = 25
  end
end
