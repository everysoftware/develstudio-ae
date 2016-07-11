# История изменений DevelStudio AE

**DevelStudio AE (Aero Edition)** - авторская сборка Ивана Александровича Стасевича на основе **DevelStudio 3.0.2.0 (Beta 2)** и движка [SoulEngine](https://github.com/dim-s/soulengine). Автор также известен под псевдонимом **Дима Скрипов**.

## Оглавление

| Версия | Номер версии | Дата и время выпуска |
| --- | --- | --- |
| [Beta 2](#beta-2) | `3.2.0.2` | 11.07.2016, 14:22 |
| [Beta 1](#beta-1) | `3.2.0.1` | 31.05.2016, 11:05 |
| [Alpha 2](#alpha-2) | `3.1.0.2` | 04.10.2015, 13:27 |

<a id="beta-2"></a>

## Beta 2 - 11.07.2016

**Версия:** `3.2.0.2` · **Время выпуска:** 14:22.

Beta 2 продолжает линию Beta 1.

### Добавлено

- Компоненты `TOzSwitch`, `TOzButton`, `TVideoBox`, `TPrintDialog`, `TFindDialog`, `TFlatEdit`, `TFlatMemo`, `TReplaceDialog`, `TLoader`, `TScreenshot`.
- Украинский, белорусский и французский языки; возвращена вкладка «Язык».
- Стили подсветки Atom Dark, COM NET, Light, Night, DevelStudio AE, Java и Grey.
- Классы `addMotion_mouse` для перемещения объектов, `CostumizeSynEdit` для добавления подсветки в `TSynEdit` и SIMPLE HTML DOM для разбора HTML.
- Класс `Bcompiler` для компиляции содержимого файла или строки в байт-код вместо функции `encodeByteFile`.
- Свойство Double Buffered у `TForm`.
- Свойства Right Edge со значением по умолчанию `80` и Active Line Color со значением `clWindow` у `TSynEdit` и `TSynEditEx`.
- Пункт «Выделить всё» в контекстном меню формы.
- Пункты «Создать бэкап», «Полный экран», «Php To Phb» и «Decompiler» в верхнем меню; иконка пункта «Настройки проекта».
- Отображение времени сборки после компиляции и цветовое разделение сообщений журнала.
- Пример работы с `ProgressBarEx` и демонстрационные проекты TaskBar, TGoogleVoice, SynTactics, CCBuilder, FrozenBrowser, pdarkness, rcompiler, BettIDE, DiOS и Decompiler by Senchick.

### Изменено

- Обновлена заставка: светлый стиль и отображение загрузки в процентах.
- Обновлены окно закрытия среды и окно «О программе».
- Новые диалоги перенесены в группу «Диалоги».
- Ширина новой формы увеличена с `500` до `504`.
- Функция `scanDirMod` заменена классом с новым способом использования.
- Обновлены иконки `TCheckBox`, создания и сохранения проекта.
- В окно компиляции добавлен флажок «Защитить проект».
- Верхняя панель кнопок получила плоское оформление.
- Журнал переведён в режим только для чтения, выделение отключено.

### Перевод

- Переведены пункт Grouping в контекстном меню формы, свойства `TPrintDialog`, `TFindDialog`, `TReplaceDialog` и события `TFindDialog`, `TReplaceDialog`.

### Исправлено

- Ошибка `Identifier Expected on line 10`, связанная с пустым стилем рамки новой формы.
- При попытке удалить единственную форму проекта выводится сообщение об ошибке.
- Исправлено резервное копирование проектов.

### Удалено

- Малоиспользуемые демонстрационные проекты.
- Функция `encodeByteFile`, заменённая классом `Bcompiler`.

### Скриншоты

#### Заставка

![Заставка, DevelStudio AE Beta 2](docs/screenshots/beta-2/splash.png)

#### Конструктор форм

![Конструктор форм, DevelStudio AE Beta 2](docs/screenshots/beta-2/form-designer.png)

#### Редактор PHP-кода

![Редактор PHP-кода, DevelStudio AE Beta 2](docs/screenshots/beta-2/php-editor.png)

#### О программе

![О программе, DevelStudio AE Beta 2](docs/screenshots/beta-2/about.png)

<a id="beta-1"></a>

## Beta 1 - 31.05.2016

**Версия:** `3.2.0.1` · **Время выпуска:** 11:05.

Beta 1 - новая сборка Aero Edition, созданная с нуля. Она начинает отдельную линию разработки относительно Alpha.

### Редактор и интерфейс

- Улучшена плавность прокрутки рабочей области конструктора форм.
- Шрифт Tahoma заменён на Segoe UI; изменены цвет главного окна `fmMain`, цвет рамки изменения размеров формы и иконки компонентов.
- Обновлены заставка, иконка среды и стандартная иконка скомпилированного проекта.
- Добавлено приветствие «Добро пожаловать в DevelStudio AE!».
- Обновлены год и версия в `start.php`.
- Добавлены утилита Eval, вкладка «Поиск» и замена в редакторе PHP-кода.
- Добавлены стили подсветки DevelNext и Notepad++; подсказки свойств работают по образцу DevelNext.
- Исправлены ошибки перевода.
- Удалены кнопка запуска в режиме отладки, вкладка Language и английская локализация. В меню «Помощь» оставлен только пункт «О программе».
- Изменён цвет панели компонентов `CattegoryButtons`.

### Проекты и резервное копирование

- Исправлено резервное копирование: его можно отключить флажком «Бэкап проектов» в настройках.
- По умолчанию сохраняется одна резервная копия с интервалом 15 минут.
- Исправлена ошибка при пустом значении свойства «Стиль рамки».
- Добавлены справочник DS и функция `encodeByteFile` для обработки содержимого файла с помощью BCompiler.
- Удалены ненужные библиотеки PHP и оставшиеся файлы второй версии DS.

### Компоненты и API

- Компонент «Дерево» принимает текст в виде массива.
- Всем компонентам добавлен метод `on` для назначения обработчиков событий.
- Компоненты устанавливаются без перезапуска среды; новые компоненты объединены в группу DevelStudio AE.
- Обновлён сплиттер, возвращён `THttpClient`, добавлены события `TStatusBar` и свойство «Стиль рамки» у `TEdit`.
- Добавлены компоненты:
  - `TVK`, `TSynEdit`, `TWinAPI`, `TStringGridMod`, `TServer`, `TMusic`, `TListView`, `TIB`, `TGoogleVoice`, `TColorBox`, `TColor`, `TClicker`.
  - `TFlatButton`, `TUIButton`, `TSynEditEx`, `TStyledBtn`, `TSock`, `TSampSocket`, `TMultiButton`, `TAnButton`, `TDE`, `TTarget`, `TRunningLine`, `TXors3D`.
  - `TButton`, `TSkype`, `TSkinManager`, `ProgressBarEx`, `TCattegoryButtons`, `TNextInspector`.
- Добавлены или подключены классы `Base32`, `myExemod` с подсказками синтаксиса, `resizer` для плавной анимации по образцу ozScript 4.0, `PowerAPI`, `memory` и `ThemeProgress`.
- Подключена функция `array_split` для преобразования массива в текст.
- Исправлена функция `scanDirMod`: сначала выводятся каталоги.

### Библиотеки и дополнительные материалы

- Добавлены расширения `php_bass`, `php_Dump`, `php_memory`, `php_MWebCam`, `php_skins`, `php_SkypeAPI`, `php_TWinTaskbar`, `php_vk4ds`, `php_winbinder`, `php_xcache`, `php_winmm`.
- Добавлена папка `classes` с дополнительными материалами:
  - `TVK`, `bass.dll`, `bb_code.php`, `class_swap.php`, `Encryption.php`, `filesize.php`, `GetIP.php`, `LangChange.dll`, `mail.phb`, `music.php`, `mycrypt.php`.
  - `parser_classes.php`, `process.php`, `QCLICESS.php`, `Search_Text.php`, `Slider3dItem_class.php`, `strend.php`, `SynTactics.php`, `t_class.php`, `ThemeAPI.php`, `Theard.php`.
  - `TResizer.php`, `tulipIP.php`, `users_class.php`, `V8JS.php`, `video.dll`, `vk_api.php`, `volume.dll`, `WinAPP-pusk.php`, `windows.php`.
  - Примеры работы с Taskbar и `TGoogleVoice` в формате `.inf`.

### Скриншоты

#### Заставка

![Заставка, DevelStudio AE Beta 1](docs/screenshots/beta-1/splash.png)

#### Конструктор форм

![Конструктор форм, DevelStudio AE Beta 1](docs/screenshots/beta-1/form-designer.png)

#### Редактор PHP-кода

![Редактор PHP-кода, DevelStudio AE Beta 1](docs/screenshots/beta-1/php-editor.png)

#### О программе

![О программе, DevelStudio AE Beta 1](docs/screenshots/beta-1/about.png)

<a id="alpha-2"></a>

## Alpha 2 - 04.10.2015

**Версия:** `3.1.0.2` · **Время выпуска:** 13:27.

Alpha 2 продолжает линию сборок Aero Edition, начатую с Alpha 1.

### Компоненты

- Добавлена группа **Flat Design** со следующими компонентами:
  - `TFlatButton` - автор OnericOzelot.
  - `TFlatEdit` - автор Иван Стасевич.
  - `TFlatMemo` - автор Иван Стасевич.
  - `TFlatLabel` - автор Иван Стасевич.
- Добавлены компоненты:
  - `TStyledBtn`.
  - `TAnButton` - автор Senchik.
  - `TTarget` - автор MrTime.
  - `UIButton`.
- Обновлён компонент `TSplitter`.
- Исправлен размер компонентов `TStyledBtn` и `UIButton`: ранее по умолчанию он составлял `0 × 0`.
- В `TSynEdit` по умолчанию включена нумерация строк.
- Компоненту «Статус-панель» добавлено событие «Клик» (`onClick`).

### Интерфейс и инструменты

- Шрифт интерфейса среды изменён на **Segoe UI**.
- Добавлена утилита изменения краёв, расположенная в каталоге `DevelStudio AE/dev/`.
- Из меню «Помощь» удалены ненужные пункты.
- Исправлена ошибка главного меню, присутствовавшая в предыдущей сборке.

### Демонстрационные проекты

- Добавлен **CC Builder** - автор Иван Стасевич.
- Добавлен **Emulator** - автор Иван Стасевич.

### Скриншоты

#### Заставка

![Заставка DevelStudio AE Alpha 2](docs/screenshots/alpha-2/splash.png)

#### Конструктор форм

![Конструктор форм DevelStudio AE Alpha 2](docs/screenshots/alpha-2/form-designer.png)

#### Редактор PHP-кода

![Редактор PHP-кода DevelStudio AE Alpha 2](docs/screenshots/alpha-2/php-editor.png)

#### О программе

![Окно «О программе» DevelStudio AE Alpha 2](docs/screenshots/alpha-2/about.png)
