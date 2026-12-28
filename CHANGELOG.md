# Changelog

## [0.6.0] — 2026-12-28

- **Breaking change.** Regenerate [all 612 operations](docs/OPERATIONS.md#operation-index) with SDK Generator 6.0.0. This release requires SDK Runtime 5, SDK Client 0.2 and Typed Array 2.
- Replace the previous configuration with `SDKRuntime\Connector` and import resources from `StripeSDK\Api`. See the [quick start](README.md#quick-start) and [upgrade notes](README.md#upgrading-from-050).
- Check the [changed Stripe types](docs/OPERATIONS.md#enum-imports) before reusing an existing account, price or source enum import.
- Reuse matching inline enums and parameter groups. Check [enum imports](docs/OPERATIONS.md#enum-imports) when upgrading.
- Update [DTO imports](docs/OPERATIONS.md#dto-imports). Named types follow the schema and inline types follow the route.
- Create a PaymentIntent with typed form fields and a Runtime 5 connector. Verify HTTP Basic authentication, nested form encoding and response hydration with a simulated transport.

## [0.5.0] — 2026-12-11

Regenerated all 612 operations from the same Stripe contract using sdk-generator 4.0.0. The package requires `sdk-generator/sdk-runtime:^3.0` and `sdk-generator/typed-array:^1.5`. The generated names of enums and collections changed. Empty objects use `stdClass` where a class has no fields, and closed optional empty form bodies are omitted from operation signatures. See the [generator migration guide](https://github.com/sdk-generator/sdk-generator/blob/v4.0.0/docs/SEPARATE_INPUTS.md) and [collection guide](https://github.com/sdk-generator/sdk-generator/blob/v4.0.0/docs/COLLECTIONS.md).

The quick start passes a generated `PaymentMethodsDTO` to the inline PaymentIntent form. A mock transport verifies its encoded fields and HTTP Basic header. PHPStan at its maximum level and the autoload test cover all 7,805 generated PHP files.

## [0.4.0] — 2026-12-08

Regenerated from the same API contract with sdk-generator 3.0.0 and requires `sdk-generator/sdk-runtime ^2.1.0`. Operations now take separate body, query, header and cookie arguments where the contract declares them. Review signatures and generated input classes when upgrading. The [input migration guide](https://github.com/sdk-generator/sdk-generator/blob/v3.0.0/docs/SEPARATE_INPUTS.md) lists the new locations and examples.

## [0.3.0] — 2026-12-04

**Breaking: the runtime namespace is now `SDKGenerator\Runtime`** (it was `Dmorenof\SdkRuntime`). Requires `sdk-generator/sdk-runtime` `^2.0.0`. The SDK's own namespace (`StripeSDK\`) and its classes are unchanged, so code that only uses them keeps working. Code that names runtime classes directly (for example `ApiException`, `Security\SecurityCredentials` or `Transport\RetryPolicy`) changes `Dmorenof\SdkRuntime\` to `SDKGenerator\Runtime\`. No behavior change. Checked: sdk-generator 2.0.0 generates exactly this `src/` from `contract/`.

## [0.2.0] — 2026-12-03

Regenerated with sdk-generator 1.19.0 on `sdk-generator/sdk-runtime` `^1.16.0`: the 1,698 anyOf/oneOf classes say which branch a value belongs to by its marks (JSON type, required members, members with a few fixed values such as `object` or `deleted`) instead of carrying the schemas of every model they reach. The package's PHP goes from 336 MB to 13.5 MB and no class is over 200 KB. Measured (PHP 8.4, median of 9 fresh processes): first call of `GET /v1/customers/{id}` 14.4 → 4.9 ms without OPcache and 3.8 → 1.6 ms with its file cache, memory 6.3 → 1.3 MB; a list of 100 charges 40 → 8 ms on the first call. The same branches are picked as before. `Customer` and `Deleted\Customer` (and every `deleted_*` model) stay separate classes. Fix: a nullable union such as `charge.application = null` is read as null instead of refusing the whole list of charges.

## [0.1.2] — 2026-12-03

New package name: `sdk-generator/stripe-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/stripe-sdk`. The package declares `replace: dmorenof/stripe-sdk`, and `dmorenof/stripe-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.1] — 2026-11-25

Regenerated with sdk-generator 1.15.4: every collection and map says what it holds in its PHPDoc, so static analysis knows the type of each item (iterating a collection no longer gives `mixed` at PHPStan max). Requires `dmorenof/sdk-runtime` `^1.14.1`. Nothing changes at run time.

## [0.1.0] — 2026-11-25

First version, generated with sdk-generator 1.15.2 on sdk-runtime 1.13.0 from the contract in `contract/`. Checked against the contract (generation, PHPStan at the maximum level, serialization of requests); not exercised against the live service.
