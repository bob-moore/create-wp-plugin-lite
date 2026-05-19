# Placeholder Plugin

[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-3858e9?logo=wordpress&logoColor=fff)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4?logo=php&logoColor=fff)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](https://www.gnu.org/licenses/gpl-2.0.html)

Starter plugin framework.

## Getting Started

1. Clone or download this repository.
2. Run the scaffold script to personalize it for your plugin:

```bash
composer run create-plugin
```

The script will prompt for your plugin name, namespace, and other details, then perform a global search-and-replace across all source files.

3. Install dependencies:

```bash
composer install
npm install
```

4. Compile assets:

```bash
npm run compile
```

## Architecture

| Path | Purpose |
|------|---------|
| `Plugin.php` | WordPress plugin header and bootstrap |
| `inc/Controller.php` | Service container setup and hook registration |
| `inc/Services/` | Reusable utility services (URL/path resolvers) |
| `inc/Utilities.php` | Static path/URL helpers |
| `src/` | TypeScript/SCSS source for editor and frontend assets |
| `scripts/` | Build and scaffold tooling |

## Scripts

| Command | Description |
|---------|-------------|
| `composer run create-plugin` | Scaffold this starter into a named plugin |
| `npm run build` | Lint, fix, and compile all assets |
| `npm run compile` | Compile TypeScript and SCSS |
| `npm run start` | Watch for changes (development) |
| `composer run phpunit` | Run PHPUnit tests |
| `composer run phpstan` | Run PHPStan static analysis |
| `composer run phpsniff` | Run PHP_CodeSniffer |

## Using as a Composer Dependency

This plugin is designed to run standalone or as a Composer dependency inside another plugin or theme:

```bash
composer require placeholder/plugin
```

```php
use Placeholder\Plugin\Controller as PlaceholderPlugin;

$controller = new PlaceholderPlugin(
    plugin_dir_url( __FILE__ ) . 'vendor/placeholder/plugin/',
    plugin_dir_path( __FILE__ ) . 'vendor/placeholder/plugin/'
);
$controller->mount();
```

## License

GPL-2.0-or-later — see [LICENSE](LICENSE).
