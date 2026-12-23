<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetChargesSearchResponse200};
use \StripeSDK\Query\GetChargesSearchQuery;

final class V1ChargesSearchApi extends StripeSDK
{
    public static function get(
        GetChargesSearchQuery $query,
        ?Connector $connector = null,
    ): GetChargesSearchResponse200|Error|null {
        /** @var GetChargesSearchResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/charges/search',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetChargesSearchResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
