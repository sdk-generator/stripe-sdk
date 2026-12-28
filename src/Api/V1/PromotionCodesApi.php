<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PromotionCode};
use \StripeSDK\DTOs\V1\PromotionCodes\Post;
use \StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post as ByPromotionCodePost;
use \StripeSDK\DTOs\V1\PromotionCodes\Get\Response200;
use \StripeSDK\Path\V1\PromotionCodes\ByPromotionCode;
use \StripeSDK\Query\V1\PromotionCodes\Get;
use \StripeSDK\Query\V1\PromotionCodes\ByPromotionCode\Get as ByPromotionCodeGet;

final class PromotionCodesApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/promotion_codes',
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

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): PromotionCode|Error|null {
        /** @var PromotionCode|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/promotion_codes',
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
            responses: [200 => PromotionCode::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPromotionCode(
        ByPromotionCode $path,
        ?ByPromotionCodeGet $query = null,
        ?Connector $connector = null,
    ): PromotionCode|Error|null {
        /** @var PromotionCode|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/promotion_codes/{promotion_code}',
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
            responses: [200 => PromotionCode::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByPromotionCode(
        ByPromotionCode $path,
        ByPromotionCodePost|null $body = null,
        ?Connector $connector = null,
    ): PromotionCode|Error|null {
        /** @var PromotionCode|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/promotion_codes/{promotion_code}',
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
            responses: [200 => PromotionCode::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
