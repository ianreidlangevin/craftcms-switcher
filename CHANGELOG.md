# Switcher

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/) and this project adheres to [Semantic Versioning](http://semver.org/).

## 2.0.0 - 2026-04-03
### Changed
- Dropped Craft 3/4 support; now requires `craftcms/cms: ^5.0` and PHP `^8.2`
- Added `void` return type to `Plugin::init()` as required by Craft 5
- Added `$schemaVersion` property to the plugin class
- Removed unused `Settings` model import and `FileHelper` import from main plugin class
- Added typed properties to `SwitcherServices` (`array`, `?Site`)
- Fixed `SwitcherServices::__construct()` to call `parent::__construct()` (required by Yii2 components)
- Added `string` and `array` return types to Twig extension methods
- Removed unused `Craft` import from `SwitcherTwigExtension`
- Replaced `and` with `&&` in boolean condition for PHP best practices

## 1.4
### Updated
- Fix missing element id when validating a front-end form returning the entry object

## 1.3
### Updated
- Fix $site variable error and run Craft 5 Rector ruleset

## 1.2
### Updated
- Add support for Craft CMS ^5.0

## 1.1
### Changed
- Breaking: The localeAlternate() Twig function has been removed. Instead, use the default getSwitcherSites function with default parameters.
- The Twig function previously known as langSwitcher() has been renamed to getSwitcherSites(). However, the legacy name remains supported for backward compatibility.
- The readme has been updated with more detailed usage instructions.

## 1.0.4
### Updated
- The URLs for issues and the changelog have been modified.

## 1.0.3
### Fixed
- Resolved strict mode issues in buildDataForElement() method for loose comparison in in_array. The strict comparison wasn't functional in PHP versions earlier than 8.0.8.

## 1.0.2
### Fixed
- Rectified a missing declaration for the switcherValues variable.

## 1.0.1
### Fixed
- Rectified a mistaken variable name in the ReadMe.
- Fixed URI if entry is set to home

## 1.0.0
### Introduced
- Initial release of the plugin
