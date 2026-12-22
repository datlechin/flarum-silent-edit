# Silent Edit

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-silent-edit.svg)](https://packagist.org/packages/datlechin/flarum-silent-edit) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-silent-edit.svg)](https://packagist.org/packages/datlechin/flarum-silent-edit) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

A [Flarum](https://flarum.org) extension. Lets moderators clear the "Edited" label on posts.

![The Clear last edit control on an edited post](screenshots/post-controls.png)

## Features

- Adds **Clear last edit** to the controls of an edited post.
- Clearing removes the "Edited" label and who edited the post. The content is not changed.

## Installation

Requires Flarum 2.0 and PHP 8.2.

```sh
composer require datlechin/flarum-silent-edit:"*"
```

## Updating

```sh
composer update datlechin/flarum-silent-edit:"*"
php flarum cache:clear
```

## Permissions

| Permission | Default | Allows |
| --- | --- | --- |
| Clear last edit information | Admins | Clearing the last edit of a post. With Tags, it can be granted per tag. |

## Sponsors

If this extension is useful to you, you can sponsor the work via [GitHub Sponsors](https://github.com/sponsors/datlechin) or [Buy Me a Coffee](https://buymeacoffee.com/ngoquocdat).

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-silent-edit)
- [GitHub](https://github.com/datlechin/flarum-silent-edit)
- [Discuss](https://discuss.flarum.org/d/30064)
