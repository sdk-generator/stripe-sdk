# Releasing Stripe SDK

**Status:** the root `VERSION` file records the release version.

- Package: https://packagist.org/packages/sdk-generator/stripe-sdk
- Default branch: `master` (to be protected, with the required checks `test` and `validate`)
- PHP: `>=8.4`
- License: MIT for the SDK's own code, with third-party notices in `NOTICE.md`
- Source API contract: `contract/` (see `NOTICE.md` for where it comes from and what it leaves open)
- Automated tests do not call the live service.

## Requirements

- Generate `src/` from `contract/stripe-spec3.json` with `sdk-generator 4.0.0`. The SDK requires `sdk-generator/sdk-runtime:^3.0` and `sdk-generator/typed-array:^1.5`.
- Run `composer test` and `composer analyse` after regeneration. Record the checks in `CHANGELOG.md`.

## Publishing

A release is requested only when the owner confirms it, and only when its work is finished and proven; versions are not published piecemeal.
The workflow `.github/workflows/release.yml` publishes **only after** a pull request that changes `VERSION` merges to `master`: it validates the manifest, installs dependencies, runs the syntax check and PHPUnit, audits dependencies, creates the immutable tag `vX.Y.Z` on that commit and publishes the GitHub Release. An existing tag is never moved.
