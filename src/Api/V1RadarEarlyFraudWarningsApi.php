<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetRadarEarlyFraudWarningsResponse200, RadarEarlyFraudWarning};
use \StripeSDK\Path\EarlyFraudWarningPath;
use \StripeSDK\Query\{ExpandQuery, GetRadarEarlyFraudWarningsQuery};

final class V1RadarEarlyFraudWarningsApi extends StripeSDK
{
    public static function get(
        ?GetRadarEarlyFraudWarningsQuery $query = null,
        ?Connector $connector = null,
    ): GetRadarEarlyFraudWarningsResponse200|Error|null {
        /** @var GetRadarEarlyFraudWarningsResponse200|Error|null $result */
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
            responses: [200 => GetRadarEarlyFraudWarningsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByEarlyFraudWarning(
        EarlyFraudWarningPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): RadarEarlyFraudWarning|Error|null {
        /** @var RadarEarlyFraudWarning|Error|null $result */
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
            responses: [200 => RadarEarlyFraudWarning::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
