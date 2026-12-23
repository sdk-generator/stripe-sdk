<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetIssuingDisputesResponse200, IssuingDispute, PostIssuingDisputesBody, PostIssuingDisputesDisputeBody
};
use \StripeSDK\Path\DisputePath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingDisputesQuery};

final class V1IssuingDisputesApi extends StripeSDK
{
    public static function get(
        ?GetIssuingDisputesQuery $query = null,
        ?Connector $connector = null,
    ): GetIssuingDisputesResponse200|Error|null {
        /** @var GetIssuingDisputesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/disputes',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetIssuingDisputesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostIssuingDisputesBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingDispute|Error|null {
        /** @var IssuingDispute|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/disputes',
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
            responses: [200 => IssuingDispute::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByDispute(
        DisputePath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IssuingDispute|Error|null {
        /** @var IssuingDispute|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/disputes/{dispute}',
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
            responses: [200 => IssuingDispute::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByDispute(
        DisputePath $path,
        PostIssuingDisputesDisputeBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingDispute|Error|null {
        /** @var IssuingDispute|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/disputes/{dispute}',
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
            responses: [200 => IssuingDispute::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
