<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetSetupAttemptsResponse200};
use \StripeSDK\Query\GetSetupAttemptsQuery;

final class V1SetupAttemptsApi extends StripeSDK
{
    public static function get(
        GetSetupAttemptsQuery $query,
        ?Connector $connector = null,
    ): GetSetupAttemptsResponse200|Error|null {
        /** @var GetSetupAttemptsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/setup_attempts',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetSetupAttemptsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
