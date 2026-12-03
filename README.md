# JisanUtils

A Pocketmine-MP 5 library for common Pocketmine plugins utils

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![PocketMine-MP](https://img.shields.io/badge/PocketMine--MP-5.x-4A90D9)
![AxolotlPM](https://img.shields.io/badge/AxolotlPM-5.x-2E8B57)
![Composer](https://img.shields.io/badge/Composer-virion-885630?logo=composer&logoColor=white)
[![License](https://img.shields.io/badge/License-PolyForm%20Noncommercial%201.0.0-blue)](LICENSE.txt)

---

## Installation

### Requirements

- **PHP 8.1** or later
- **PocketMine-MP 5** or **AxolotlPM 5** (API `5.0.0`)
- **Composer**, and **Pharynx** to build your plugin

### With Composer (Packagist)

```bash
composer require rubenjisan/jisanutils
```

Keep PocketMine/AxolotlPM and Pharynx as development dependencies of your plugin so they are not bundled into your `.phar`:

```json
{
  "require": {
    "rubenjisan/jisanutils": "^0.1"
  },
  "require-dev": {
    "axolotl-pm/pocketmine-mp": "^5.51.0",
    "sof3/pharynx": "^0.3.6"
  }
}
```

### Directly from GitHub

If you prefer not to use Packagist, add the repository to your plugin's `composer.json`:

```json
{
  "repositories": [
    { "type": "vcs", "url": "https://github.com/RubenJisan/JisanUtils" }
  ]
}
```

Then run `composer require rubenjisan/jisanutils`.

### Building your plugin

This library is a **virion**: it only works inside a `.phar` built with Pharynx, not from a plugin folder.

```bash
php -dphar.readonly=0 vendor/bin/pharynx -i=. -c -p=YourPlugin.phar
```

---

## Quick start

```php
use rubenjisan\JisanUtils\JisanUtils;

echo JisanUtils::getVersion();
```

---

## Project structure

```
JisanUtils/
+-- composer.json
+-- README.md
+-- LICENSE.txt
\-- src/rubenjisan/JisanUtils/
    \-- JisanUtils.php
```

---

## Author

**RubenJisan**
[GitHub](https://github.com/RubenJisan)

---

## License

Licensed under the [PolyForm Noncommercial License 1.0.0](LICENSE.txt).
You may use, copy and modify this library for noncommercial purposes only.
Commercial use, including selling it, requires a separate license from the author.

Required Notice: Copyright (c) 2026 RubenJisan (https://github.com/RubenJisan)
