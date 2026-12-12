**English** | [Русский](README.ru.md)

<div align="center">
  <img src="docs/screenshots/beta-4/splash.png" alt="DevelStudio AE" width="640">
  <h1>DevelStudio AE - Beta 4</h1>
  <p>Aero Edition - visual PHP desktop application development for Windows.</p>
  <p><a href="https://github.com/everysoftware/develstudio-ae/releases/tag/v3.2.0.4">Download Beta 4</a> · <a href="CHANGELOG.md">Changelog</a></p>
</div>

**Version 3.2.0.4 · April 2, 2017.**

DevelStudio AE combines a visual form designer, UI components, PHP event handlers, and Windows application build tools. It is based on **DevelStudio 3.0.2.0 (Beta 2)** and [SoulEngine](https://github.com/dim-s/soulengine).

![DevelStudio AE form designer](docs/screenshots/beta-4/form-designer.png)

## Continuing development

DevelStudio AE is continued by **[DevelStudio XL](https://github.com/everysoftware/develstudio-xl)**. The Beta 4 distribution already includes `logo.png` and an About dialog using the XL name, documenting the transition to the next build.

According to the author's records, **AE Beta 4 had been downloaded 3,239 times by August 19, 2021**, the release date of XL Beta 4.

## Features

- Visual form designer with component properties and events.
- PHP editor with highlighting, search, replacement, and formatting.
- Eval utility for executing code without running a project.
- Project backups, including manual backup creation.
- Multimedia, networking, system, and UI components, bundled PHP extensions and examples.
- Application building, event obfuscation, and protection tools.
- Xors3D integration and examples; DirectX 10 is required for Xors3D.

## Getting started

1. Download **DevelStudio AE Beta 4.rar** (the original distribution format) or **DevelStudio AE Beta 4.zip** (the repackaged version) from the release page.
2. Extract the complete archive to a folder on Windows.
3. Launch `DevelStudio.exe`. Keep its libraries and `core/`, `system/`, `ext/` directories alongside it.
4. Open a project from `demos/`, or create one and add components and event handlers.
5. Run the project or use the IDE build tools to produce an executable.

PHP is bundled; no separate PHP installation is needed. Native macOS and Linux execution is not provided. A complete, verified procedure for rebuilding all native libraries from source is not available.

## Screenshots

![PHP editor](docs/screenshots/beta-4/php-editor.png)

![About dialog](docs/screenshots/beta-4/about.png)

## Development lines

Alpha, Beta 1-3, and Beta 4 use three distinct build foundations. Alpha 1, Beta 1, and Beta 4 were rebuilt from scratch; Alpha 2 continues Alpha, while Beta 2 and Beta 3 continue Beta 1. See [CHANGELOG.md](CHANGELOG.md) for each version.

## Credits

**Build author: Ivan Alexandrovich Stasevich (Стасевич Иван Александрович), Every Software**. **Dima Skripov / Dmitry Alekseevich Skripov (Скрипов Дмитрий Алексеевич)** is his pseudonym, which appears in the application and its files.

Original DevelStudio and SoulEngine: **Dmitry Gennadyevich Zaytsev (Зайцев Дмитрий Геннадьевич), Dim-S SoftWare**. The About dialog also credits Andrey Zenin. See [Acknowledgements](docs/CREDITS.md) for thanks to the developers of DevelStudio Kashaket Edition, Lonadels Edition, and the bundled components.

## Community

[Current Every Software community on Telegram](https://t.me/evsoft) · [Former distribution group on VK](https://vk.ru/develstudio_xl).

## Encodings and repository contents

Legacy scripts use Windows-1251. `.gitattributes` stores them as UTF-8 in Git and restores CP1251 on checkout. Use Git with `working-tree-encoding` support. For running the IDE, use the attached release archives: automatic GitHub source ZIPs do not restore working encodings. In your IDE, use CP1251 for paths listed in `.gitattributes` and UTF-8 for Markdown. `.idea/` settings remain local.

| Path | Purpose |
| --- | --- |
| `core/` | SoulEngine |
| `system/` | IDE scripts and forms |
| `ext/` | PHP extensions |
| `demos/` | Examples |
| `classes/` | Additional classes |
| [CHANGELOG.md](CHANGELOG.md) | Version history |
| [docs/CREDITS.md](docs/CREDITS.md) | Acknowledgements |
| `docs/screenshots/` | Screenshots across versions |

## Licensing

Under the distribution's stated licensing terms, SoulEngine (`core/`) is BSD-licensed and the IDE (`system/`) is GPL v3.0. Exceptions: `system/models/compile.phb`, `system/models/codegen.phb`, `system/blanks/loader.phb`; the bundled document permits unrestricted redistribution of these files. Attribution and license identification are required when using modules. Third-party libraries retain their own terms.
