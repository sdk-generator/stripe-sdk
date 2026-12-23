<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, FeeRefund, GetApplicationFeesIdRefundsResponse200, PostApplicationFeesFeeRefundsIdBody,
    PostApplicationFeesIdRefundsBody
};
use \StripeSDK\Path\{FeeIdPath, IdPathb7a765a9};
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1ApplicationFeesRefundsApi extends StripeSDK
{
    public static function getByFeeAndId(
        FeeIdPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): FeeRefund|Error|null {
        /** @var FeeRefund|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/application_fees/{fee}/refunds/{id}',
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
            responses: [200 => FeeRefund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByFeeAndId(
        FeeIdPath $path,
        PostApplicationFeesFeeRefundsIdBody|null $body = null,
        ?Connector $connector = null,
    ): FeeRefund|Error|null {
        /** @var FeeRefund|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/application_fees/{fee}/refunds/{id}',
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
            responses: [200 => FeeRefund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetApplicationFeesIdRefundsResponse200|Error|null {
        /** @var GetApplicationFeesIdRefundsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/application_fees/{id}/refunds',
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
            responses: [200 => GetApplicationFeesIdRefundsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb7a765a9 $path,
        PostApplicationFeesIdRefundsBody|null $body = null,
        ?Connector $connector = null,
    ): FeeRefund|Error|null {
        /** @var FeeRefund|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/application_fees/{id}/refunds',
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
            responses: [200 => FeeRefund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
