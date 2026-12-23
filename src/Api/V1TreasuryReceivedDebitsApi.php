<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTreasuryReceivedDebitsResponse200, TreasuryReceivedDebit};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryReceivedDebitsQuery};

final class V1TreasuryReceivedDebitsApi extends StripeSDK
{
    public static function get(
        GetTreasuryReceivedDebitsQuery $query,
        ?Connector $connector = null,
    ): GetTreasuryReceivedDebitsResponse200|Error|null {
        /** @var GetTreasuryReceivedDebitsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/received_debits',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTreasuryReceivedDebitsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TreasuryReceivedDebit|Error|null {
        /** @var TreasuryReceivedDebit|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/received_debits/{id}',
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
            responses: [200 => TreasuryReceivedDebit::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
