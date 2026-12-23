<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Balance, Error};
use \StripeSDK\Query\ExpandQuery;

final class V1BalanceApi extends StripeSDK
{
    public static function get(
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Balance|Error|null {
        /** @var Balance|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/balance',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Balance::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
