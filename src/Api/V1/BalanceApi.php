<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Balance, Error};
use \StripeSDK\Query\V1\Balance\Get;

final class BalanceApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
