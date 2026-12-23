# Stripe SDK for PHP (generated)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/stripe-sdk.svg)](https://packagist.org/packages/sdk-generator/stripe-sdk)

**The whole Stripe API as typed PHP, generated from Stripe's public OpenAPI document.**

612 operations and thousands of typed models, generated from the OpenAPI document Stripe publishes. Nested form fields such as `custom_fields[0][key]` are sent exactly as Stripe expects.

> Unofficial. Not affiliated with, endorsed by or supported by Stripe. See [NOTICE.md](NOTICE.md).

## Runtime 4 preview

See the [enum imports](docs/OPERATIONS.md#enum-imports) when upgrading from a previous preview.

Import [`Post`](docs/OPERATIONS.md#dto-imports) from `StripeSDK\DTOs\V1\SetupIntents`.

The [PaymentIntent example](docs/OPERATIONS.md#runtime-4-preview) builds a nested form and sets `allow_redirects` with `AutomaticPaymentMethodsAllowRedirects`. The [offline test](Tests/PaymentIntentExampleTest.php) checks HTTP Basic authentication, the encoded fields and the response.

The remaining sections describe the Runtime 3 package.

## Why this SDK

- Every resource of the 2026-09-30 API version: payments, customers, billing, Connect, issuing, terminal, tax and more.
- Expandable and nested objects are typed, including unions; errors are a typed model.
- 7,805 generated PHP files pass PHPStan at its maximum level.
- **Generated from the contract, never edited by hand.** `src/` is produced from `contract/stripe-spec3.json` by [sdk-generator](https://github.com/sdk-generator/sdk-generator) on top of the shared [sdk-runtime](https://github.com/sdk-generator/sdk-runtime): when the contract changes you regenerate, you do not patch.
- **Typed end to end.** Requests and responses use generated models. PHP 8.4 property hooks check supported rules on assignment, and typed collections check their own mutations.
- **One way to fail.** An HTTP answer the contract does not declare as success is an `ApiException` that keeps the raw response and, when the API documents it, the decoded error as a model. Network failures keep their own type.
- **Production controls included.** PSR-18 HTTP client (Guzzle by default), timeouts (30 s / 10 s by default), retries with `Retry-After`, redirect policy, middleware and per-environment servers, all in one `Configuration` object.

## Install

PHP 8.4 or later. This version uses `sdk-generator/sdk-runtime:^3.0` and `sdk-generator/typed-array:^1.5`.

```bash
composer require sdk-generator/stripe-sdk
```

## Quick start

```php
<?php
use SDKGenerator\Runtime\Security\BasicAuthCredentials;
use SDKGenerator\Runtime\Security\SecurityCredentials;
use StripeSDK\Bodies\Form\V1\PaymentIntents\Post as PaymentIntentRequest;
use StripeSDK\Configuration;
use StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodsDTO;
use StripeSDK\StripeAPISDK;
use StripeSDK\V1\PaymentIntents;

require __DIR__ . '/vendor/autoload.php';

$secretKey = getenv('STRIPE_SECRET_KEY');
if ($secretKey === false || $secretKey === '') {
    throw new RuntimeException('Set STRIPE_SECRET_KEY to a Stripe test secret key.');
}

$configuration = new Configuration();
$configuration->securityCredentials = new SecurityCredentials(['basicAuth' => new BasicAuthCredentials($secretKey, '')]);
StripeAPISDK::configure($configuration);

$intent = PaymentIntents::post(new PaymentIntentRequest(
    amount: 2000,
    currency: 'eur',
    automatic_payment_methods: new PaymentMethodsDTO((object) ['enabled' => true]),
));

echo json_encode($intent, JSON_THROW_ON_ERROR), "\n";
```

The same example is in [examples/quickstart.php](examples/quickstart.php). Every operation is listed in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## What it covers

612 operations. The biggest areas:

| Area | Operations |
| --- | --- |
| `customers` | 47 |
| `test_helpers` | 44 |
| `treasury` | 33 |
| `issuing` | 32 |
| `accounts` | 30 |
| `billing` | 29 |
| `terminal` | 26 |
| `invoices` | 18 |
| `tax` | 17 |
| `charges` | 14 |
| `payment_intents` | 12 |
| `radar` | 12 |

…and 66 more areas; the full list is in [docs/OPERATIONS.md](docs/OPERATIONS.md).

## Handling errors

```php
use SDKGenerator\Runtime\ApiException;

try {
    // ... any call from the quick start
} catch (ApiException $e) {
    echo $e->response->status, "\n";   // the HTTP status
    echo $e->response->body, "\n";     // the raw body, always kept
    var_dump($e->error);                // the decoded error model, when the API documents one
}
```

## Configuration

`Configuration` is the only place to set anything: `baseUrl`, `securityCredentials`, `headers`, `timeout`, `connectTimeout`, `retryPolicy`, `redirectPolicy`, `middleware`, `httpClient` (any PSR-18 client), `serverVariables`. Use `Client::connect($configuration)` instead of the static facades when you need several independent connections.

## Good to know

- Stripe publishes an official PHP library, `stripe/stripe-php`, which most projects should use; this package is a generated, typed alternative.
- Use a test key (`sk_test_…`) while you integrate.
- The public SDK follows the API contract. Pin a compatible version and review the changelog before upgrading.
- Release checks cover generation, static analysis and request serialization with a local transport.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://docs.stripe.com/api)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
