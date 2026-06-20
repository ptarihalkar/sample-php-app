# Sample PHP App

Minimal PHP project used to demonstrate [Dependabot](https://docs.github.com/en/code-security/dependabot) updates for Composer and GitHub Actions.

## Requirements

- PHP 8.1+
- Composer 2.x

## Setup

```bash
composer install
php public/index.php
```

## Tests

```bash
composer test
```

## Dependabot

Dependabot is configured in `.github/dependabot.yml` to:

- Check Composer dependencies weekly
- Check GitHub Actions monthly
