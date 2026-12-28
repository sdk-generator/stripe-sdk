<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Radar;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Radar\EarlyFraudWarning;
use \StripeSDK\DTOs\V1\Radar\EarlyFraudWarnings\Get\Response200;
use \StripeSDK\Path\V1\Radar\EarlyFraudWarnings\ByEarlyFraudWarning;
use \StripeSDK\Query\V1\Radar\EarlyFraudWarnings\Get;
use \StripeSDK\Query\V1\Radar\EarlyFraudWarnings\ByEarlyFraudWarning\Get as ByEarlyFraudWarningGet;

final class EarlyFraudWarningsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/radar/early_fraud_warnings',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByEarlyFraudWarning(
        ByEarlyFraudWarning $path,
        ?ByEarlyFraudWarningGet $query = null,
        ?Connector $connector = null,
    ): EarlyFraudWarning|Error|null {
        /** @var EarlyFraudWarning|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/radar/early_fraud_warnings/{early_fraud_warning}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => EarlyFraudWarning::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
