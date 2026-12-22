# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.0] - 2026-12-22

### Changed

- **Breaking:** Requires Flarum 2.0 and PHP 8.2.
- **Breaking:** The translation key `datlechin-silent-edit.admin.permissions.clearLastEdit` is renamed to `datlechin-silent-edit.admin.permissions.clear_last_edit_label`.

### Fixed

- The **Clear last edit information** permission had no effect, globally or per tag. Only admins could clear the last edit.
- **Clear last edit** was missing on posts whose editor's account was deleted.

## [2.0.0-beta.1] - 2026-02-24

### Changed

- Support for Flarum 2.0 beta.

## [0.1.0] - 2022-02-09

### Added

- Initial release.

[2.0.0]: https://github.com/datlechin/flarum-silent-edit/compare/v2.0.0-beta.1...v2.0.0
[2.0.0-beta.1]: https://github.com/datlechin/flarum-silent-edit/compare/v0.1.0...v2.0.0-beta.1
[0.1.0]: https://github.com/datlechin/flarum-silent-edit/releases/tag/v0.1.0
