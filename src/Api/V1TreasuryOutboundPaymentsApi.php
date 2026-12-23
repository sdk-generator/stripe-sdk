<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetTreasuryOutboundPaymentsResponse200, PostTreasuryOutboundPaymentsBody, TreasuryOutboundPayment
};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryOutboundPaymentsQuery};

final class V1TreasuryOutboundPaymentsApi extends StripeSDK
{
    public static function get(
        GetTreasuryOutboundPaymentsQuery $query,
        ?Connector $connector = null,
    ): GetTreasuryOutboundPaymentsResponse200|Error|null {
        /** @var GetTreasuryOutboundPaymentsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/outbound_payments',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTreasuryOutboundPaymentsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTreasuryOutboundPaymentsBody $body,
        ?Connector $connector = null,
    ): TreasuryOutboundPayment|Error|null {
        /** @var TreasuryOutboundPayment|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/outbound_payments',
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
            responses: [200 => TreasuryOutboundPayment::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TreasuryOutboundPayment|Error|null {
        /** @var TreasuryOutboundPayment|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/outbound_payments/{id}',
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
            responses: [200 => TreasuryOutboundPayment::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
