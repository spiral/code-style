<p align="center">
    <a href="https://spiral.dev"><img alt="Spiral" src="https://raw.githubusercontent.com/spiral/.github/main/logo.svg" style="width: 6in; display: block"></a>
</p>

<p align="center">Code style presets for Spiral components</p>

<div align="center">

[![Sponsor](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsor&logo=githubsponsors&logoColor=white&color=%23EA4AAA)](https://github.com/sponsors/spiral)

[![Psalm Level](https://shepherd.dev/github/spiral/code-style/level.svg)](https://shepherd.dev/github/spiral/code-style)
[![Type Coverage](https://shepherd.dev/github/spiral/code-style/coverage.svg)](https://shepherd.dev/github/spiral/code-style)
[![Mutation testing badge](https://img.shields.io/endpoint?style=flat&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fspiral%2Fcode-style%2Fmaster)](https://dashboard.stryker-mutator.io/reports/github.com/spiral/code-style/master)

</div>

<br />

This package contains the ruleset for [PHP CS Fixer](https://github.com/PHP-CS-Fixer/PHP-CS-Fixer) used by Spiral components, based on PER-CS 2.0, and a builder that turns it into a PHP CS Fixer config.

## Get Started

### Installation

```bash
composer require --dev spiral/code-style
```

[![PHP](https://img.shields.io/packagist/php-v/spiral/code-style.svg?style=flat-square&logo=php)](https://packagist.org/packages/spiral/code-style)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/spiral/code-style.svg?style=flat-square&logo=packagist)](https://packagist.org/packages/spiral/code-style)
[![License](https://img.shields.io/packagist/l/spiral/code-style.svg?style=flat-square)](LICENSE)
[![Total Downloads](https://img.shields.io/packagist/dt/spiral/code-style.svg?style=flat-square)](https://packagist.org/packages/spiral/code-style/stats)

### Configuration

Create a configuration file `.php-cs-fixer.dist.php` in the root of your project:

```php
<?php

declare(strict_types=1);

require_once 'vendor/autoload.php';

return \Spiral\CodeStyle\Builder::create()
    ->include(__DIR__ . '/src')
    ->include(__FILE__)
    ->build();
```

The builder also accepts:

- `exclude($path)` — a directory or a file inside the included paths to leave out;
- `cache($path)` — the cache file, `./runtime/php-cs-fixer.cache` by default (`null` restores the PHP CS Fixer default);
- `allowRisky(false)` — turns off the risky rules, which are on by default.

## Usage

For convenience, add the following commands to the `scripts` section of your `composer.json`:

```json
{
    "scripts": {
        "cs:diff": "php-cs-fixer fix --dry-run -v --diff",
        "cs:fix": "php-cs-fixer fix -v"
    }
}
```

Now you can run the following commands:

```bash
composer cs:diff
composer cs:fix
```

## CI integration

To check the code style in GitHub Actions, add the following workflow:

```yaml
on:
  push:
    branches:
      - '**'

name: Check Code Style

permissions:
  contents: read

jobs:
  cs-check:
    uses: spiral/gh-actions/.github/workflows/cs.yml@master
```

To let GitHub Actions fix the found issues and push the result, use this workflow instead:

```yaml
on:
  push:
    branches:
      - '**'

name: Fix Code Style

permissions:
  contents: write

jobs:
  cs-fix:
    uses: spiral/gh-actions/.github/workflows/cs-fix.yml@master
```
