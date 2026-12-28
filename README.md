# Stripe SDK for PHP (generated)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE.md)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777bb4.svg)](composer.json)
[![PHPStan level max](https://img.shields.io/badge/PHPStan-level%20max-brightgreen.svg)](phpstan.neon)
[![Packagist](https://img.shields.io/packagist/v/sdk-generator/stripe-sdk.svg)](https://packagist.org/packages/sdk-generator/stripe-sdk)

**Typed PHP for Stripe, generated from the public OpenAPI document included in this package.**

612 operations and thousands of typed models, generated from the OpenAPI document Stripe publishes. Nested form fields such as `custom_fields[0][key]` are sent exactly as Stripe expects.

> Unofficial. Not affiliated with, endorsed by or supported by Stripe. See [NOTICE.md](NOTICE.md).

## Install

Version `0.6.0` requires PHP 8.4 or later. Composer installs [SDK Runtime 5](https://github.com/sdk-generator/sdk-runtime/tree/v5.0.0), [SDK Client](https://github.com/sdk-generator/sdk-client) and [Typed Array 2](https://github.com/sdk-generator/typed-array) with the SDK.

```bash
composer require "sdk-generator/stripe-sdk:^0.6.0"
```

## Quick start

List PaymentIntents using a Stripe test secret key. The example reads existing records and leaves payments untouched. Set `STRIPE_SECRET_KEY` in your environment.

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use \SDKClient\Authentication\{Basic, Security};
use \SDKRuntime\Connector;
use \StripeSDK\Api\V1\PaymentIntentsApi;
use \StripeSDK\DTOs\V1\PaymentIntents\Get\Response200;

$key = getenv('STRIPE_SECRET_KEY') ?: throw new RuntimeException('Set STRIPE_SECRET_KEY.');
$connector = new Connector(
    PaymentIntentsApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['basicAuth' => new Basic($key, '')]),
);

$page = PaymentIntentsApi::get(connector: $connector);
if ($page instanceof Response200) {
    echo count($page->data), " payment intents on this page\n";
}
```

Run [examples/quickstart.php](examples/quickstart.php) from a checkout after `composer install`. Browse the [operation index](docs/OPERATIONS.md#operation-index) for all 612 calls and their signatures.

## Upgrading from 0.5.0

The generated classes and method signatures have changed. The [previous guide](https://github.com/sdk-generator/stripe-sdk/blob/v0.5.0/README.md) covers the earlier release.

- Import resources from `StripeSDK\Api` and check the [DTO imports](docs/OPERATIONS.md#dto-imports). Named DTOs follow the schema hierarchy. Inline DTOs follow their route.
- Replace `Configuration` with `SDKRuntime\Connector`. Pass `connector:` to keep accounts separate, or call `\StripeSDK\StripeSDK::connect($connector)` once to set a default for this SDK.
- PHP checks native types on assignment. The runtime checks request constraints before sending. Extra JSON fields on a response DTO can appear in its next payload. Review them before reusing a response as input.
- Check the [enum imports](docs/OPERATIONS.md#enum-imports) before updating fields with a fixed set of choices.

The [PaymentIntent example](docs/OPERATIONS.md#operation-example) uses the enum declared for `allow_redirects`. The [offline test](Tests/PaymentIntentExampleTest.php) verifies nested form encoding and HTTP Basic authentication.

## Handling errors

Keep `http_errors: true` on the connector. Catch `SDKRuntime\ApiException` for HTTP errors and failed response decoding. Read the status with `$error->response->getStatusCode()`. When available, `$error->error` contains the decoded error. A request that fails model validation raises `SDKRuntime\Models\ValidationException` before any HTTP call.

## What it covers

612 operations. The table lists the largest areas.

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

## Good to know

- Stripe publishes an official PHP library, `stripe/stripe-php`, which most projects should use; this package is a generated, typed alternative.
- Use a test key (`sk_test_…`) while you integrate.
- Release checks cover generation, static analysis and request serialization with a local transport.
- The quick start was checked with a simulated HTTP response. Run it against a test account or development endpoint before using real data.

## Documentation

- [Operations catalog](docs/OPERATIONS.md)
- [Vendor documentation](https://docs.stripe.com/api)
- [sdk-runtime](https://github.com/sdk-generator/sdk-runtime) (what every SDK shares) and [sdk-generator](https://github.com/sdk-generator/sdk-generator)
- [CHANGELOG.md](CHANGELOG.md), [CONTRIBUTING.md](CONTRIBUTING.md), [SECURITY.md](SECURITY.md)

## License

MIT, see [LICENSE.md](LICENSE.md). The license covers this SDK's code, not the API, its trademarks or its terms: see [NOTICE.md](NOTICE.md).
