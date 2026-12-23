<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, IssuingSettlement, PostIssuingSettlementsSettlementBody};
use \StripeSDK\Path\SettlementPath6ffee053;
use \StripeSDK\Query\ExpandQuery;

final class V1IssuingSettlementsApi extends StripeSDK
{
    public static function getBySettlement(
        SettlementPath6ffee053 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IssuingSettlement|Error|null {
        /** @var IssuingSettlement|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/settlements/{settlement}',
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
            responses: [200 => IssuingSettlement::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postBySettlement(
        SettlementPath6ffee053 $path,
        PostIssuingSettlementsSettlementBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingSettlement|Error|null {
        /** @var IssuingSettlement|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/settlements/{settlement}',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => IssuingSettlement::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
