<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\ApplicationFees\ByFee;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, FeeRefund};
use \StripeSDK\DTOs\V1\ApplicationFees\ByFee\Refunds\ById\Post;
use \StripeSDK\Path\V1\ApplicationFees\ByFee\Refunds\ById;
use \StripeSDK\Query\V1\ApplicationFees\ByFee\Refunds\ById\Get;

final class RefundsApi extends StripeSDK
{
    public static function getByFeeAndId(
        ById $path,
        ?Get $query = null,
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
        ById $path,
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
}
