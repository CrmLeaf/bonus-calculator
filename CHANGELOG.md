# Changelog

Notable changes to `crmleaf/bonus-calculator`.

Format per [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); versioning
per [Semantic Versioning](https://semver.org/spec/v2.0.0.html) - with one extra
rule this package observes, because it computes statutory figures:

> **Any change that alters a published result is at minimum a minor release**,
> and is listed under `Changed` with the notification, circular or Act section
> that prompted it.

## [Unreleased]

## [1.0.0] - 2026-08-12

### Added

- Initial release. Computes statutory bonus on the capped wage rather than the actual wage, which is the distinction between the bonus an employer owes and the bonus a spreadsheet usually produces.

### Statutory basis

- Payment of Bonus Act 1965, sections 10 and 11 - a minimum of 8.33% and a maximum of 20% - with the ₹21,000 eligibility limit and the ₹7,000 or minimum-wage calculation ceiling of section 12.

[Unreleased]: https://github.com/crmleaf/bonus-calculator/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/crmleaf/bonus-calculator/releases/tag/v1.0.0
