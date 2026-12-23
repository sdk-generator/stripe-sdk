<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Dispute, Error, GetDisputesResponse200, PostDisputesDisputeBody};
use \StripeSDK\Path\DisputePath;
use \StripeSDK\Query\{ExpandQuery, GetDisputesQuery};

final class V1DisputesApi extends StripeSDK
{
    public static function get(
        ?GetDisputesQuery $query = null,
        ?Connector $connector = null,
    ): GetDisputesResponse200|Error|null {
        /** @var GetDisputesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/disputes',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetDisputesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByDispute(
        DisputePath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Dispute|Error|null {
        /** @var Dispute|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/disputes/{dispute}',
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
            responses: [200 => Dispute::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByDispute(
        DisputePath $path,
        PostDisputesDisputeBody|null $body = null,
        ?Connector $connector = null,
    ): Dispute|Error|null {
        /** @var Dispute|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/disputes/{dispute}',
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
            responses: [200 => Dispute::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
