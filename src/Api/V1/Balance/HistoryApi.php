<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Balance;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{BalanceTransaction, Error};
use \StripeSDK\DTOs\V1\Balance\History\Get\Response200;
use \StripeSDK\Path\V1\Balance\History\ById;
use \StripeSDK\Query\V1\Balance\History\Get;
use \StripeSDK\Query\V1\Balance\History\ById\Get as ByIdGet;

final class HistoryApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/balance/history',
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

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): BalanceTransaction|Error|null {
        /** @var BalanceTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/balance/history/{id}',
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
            responses: [200 => BalanceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
