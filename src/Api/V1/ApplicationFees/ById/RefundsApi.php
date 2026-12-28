<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\ApplicationFees\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, FeeRefund};
use \StripeSDK\DTOs\V1\ApplicationFees\ById\Refunds\Post;
use \StripeSDK\DTOs\V1\ApplicationFees\ById\Refunds\Get\Response200;
use \StripeSDK\Path\V1\ApplicationFees\ById\Refunds;
use \StripeSDK\Query\V1\ApplicationFees\ById\Refunds\Get;

final class RefundsApi extends StripeSDK
{
    public static function getById(
        Refunds $path,
        ?Get $query = null,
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
        Refunds $path,
        Post|null $body = null,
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
