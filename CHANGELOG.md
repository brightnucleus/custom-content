# Change Log
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).

## Unreleased
### Changed
- Require PHP 8.0 or later for the proposed 0.3.0 release. Sites on older PHP should keep their working 0.2.x installation and lock file.

### Fixed
- Require Config 0.4.5 or later. Earlier versions lack `ConfigFactory::createSubConfig()`, which is required to load the registration defaults.
- Rebuild the German catalog so both singular taxonomy names match the translations in the PO file.
- Throw the documented `BadMethodCallException` for missing post type callbacks while preserving registered message filters and callable properties.
- Correct the imports and activation hook in the registration examples.

## [0.1.7] - 2020-02-06
### Added
- Added `show_in_rest` constant for custom taxonomies (props [@tzimpel](https://github.com/tzimpel)) [[#5](https://github.com/brightnucleus/custom-content/issues/5)]

## [0.1.6] - 2019-04-26
### Fixed
- Make sure WordPress `init` can't break arguments type [[#2](https://github.com/brightnucleus/custom-content/issues/2)]

## [0.1.5] - 2019-04-18
### Added
- Added block editor registration arguments [[#4](https://github.com/brightnucleus/custom-content/pull/4)]

## [0.1.4] - 2019-01-05
### Changed
- Changed requirements for `brightnucleus/extensions` and `doctrine/collections` to make them more flexible.

### Fixed
- Re-added missing test file that was erroneously excluded.

## [0.1.3] - 2018-09-10
### Added
- Added `Argument::PUBLICLY_QUERYABLE` to `CustomTaxonomy`.

## [0.1.2] - 2016-08-15
### Added
- German translation.

### Changed
- Used custom constructors for exceptions.
- Use `brightnucleus/localization` to make localization of Config strings work.

## [0.1.1] - 2016-08-11
### Fixed
- Fix text domain.
- Fix change log link.

## [0.1.0] - 2016-08-11
### Added
- Initial release to GitHub.

[0.1.7]: https://github.com/brightnucleus/custom-content/compare/v0.1.6...v0.1.7
[0.1.6]: https://github.com/brightnucleus/custom-content/compare/v0.1.5...v0.1.6
[0.1.5]: https://github.com/brightnucleus/custom-content/compare/v0.1.4...v0.1.5
[0.1.4]: https://github.com/brightnucleus/custom-content/compare/v0.1.3...v0.1.4
[0.1.3]: https://github.com/brightnucleus/custom-content/compare/v0.1.2...v0.1.3
[0.1.2]: https://github.com/brightnucleus/custom-content/compare/v0.1.1...v0.1.2
[0.1.1]: https://github.com/brightnucleus/custom-content/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/brightnucleus/custom-content/compare/v0.0.0...v0.1.0
