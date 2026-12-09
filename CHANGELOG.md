# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.7.2...HEAD)

<!-- New Release notes will be placed here automatically -->
## [v1.7.2](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.7.1...v1.7.2) - 2026-12-09

#### Security

- Escape titles, destinations, text and code spans when rendering Markdown, so escaped or quoted content no longer comes back as live links or raw HTML ([GHSA-4hx8-r874-2w9h](https://github.com/stefanzweifel/commonmark-markdown-renderer/security/advisories/GHSA-4hx8-r874-2w9h)). Thanks [@iefken](https://github.com/iefken) for reporting and fixing this.

### Fixed

- Fix extra blank line at the end of fenced code blocks ([#27](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/27))

## [v1.7.1](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.7.0...v1.7.1) - 2026-11-03

### Fixed

- Fix undefined href for unsafe links when allow_unsafe_links is false ([#26](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/26))

## [v1.7.0](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.6.0...v1.7.0) - 2026-10-24

### Added

- Add Support for PHP 8.6 ([#23](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/23))

### Changed

- Fix PHPStan errors ([#24](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/24))

## [v1.6.0](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.5.0...v1.6.0) - 2025-11-23

### Added

- Add PHP 8.5 Support ([#22](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/22))

## [v1.5.0](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.4.1...v1.5.0) - 2024-11-13

### Added

- Add Support for PHP 8.4 ([#21](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/21))

### Changed

- Replace Psalm with Phpstan ([#19](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/19))

## [v1.4.1](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.4.0...v1.4.1) - 2023-11-25

### Fixed

- Fix list renderer to respect original content ([#14](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/14))
- Render fenced block how it wants to be rendered ([#9](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/9))
- Fix rendering of indented code block ([#15](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/15))
- Update Strong and Emphasis Renderers to use settings available in AST Node ([#11](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/11))

## [v1.4.0](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.3.1...v1.4.0) - 2023-10-16

### Added

- Add Support for PHP 8.3 ([#8](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/8))

## [v1.3.1](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.3.0...v1.3.1) - 2023-08-01

### Fixed

- Fix Issue when rendering multi-line list items ([#7](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/7))

## [v1.3.0](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.2.0...v1.3.0) - 2023-02-21

### Changed

- Drop PHP 8.0 support, update dependencies and code standards ([#6](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/6))

## [v1.2.0](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.1.0...v1.2.0) - 2023-02-20

### Added

- Add support for task lists ([#5](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/5))

## [v1.1.0](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.0.2...v1.1.0) - 2022-10-29

### Added

- Add Support for PHP 8.2 ([#4](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/4))

## [v1.0.2](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.0.1...v1.0.2) - 2021-11-25

## Changed

- Run test suite on PHP 8.1 ([#3](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/3))

## Fixed

- Do not escape content of Code Blocks ([#2](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/2))

## [v1.0.1](https://github.com/stefanzweifel/commonmark-markdown-renderer/compare/v1.0.0...v1.0.1) - 2021-08-07

### Fixed

- Put line breaks after headings [#1](https://github.com/stefanzweifel/commonmark-markdown-renderer/pull/1)

## [v1.0.0](https://github.com/stefanzweifel/commonmark-markdown-renderer/releases/tag/v1.0.0) - 2021-08-03

- Initial Release
