<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, FeeRefund};
use \StripeSDK\DTOs\V1\ApplicationFees\ByFee\Refunds\ById\Post;
use \StripeSDK\DTOs\V1\ApplicationFees\ById\Refunds\Post as Post2;
use \StripeSDK\DTOs\V1\ApplicationFees\ById\Refunds\Get\Response200;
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
        Post|null $body = null,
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
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb7a765a9 $path,
        Post2|null $body = null,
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
