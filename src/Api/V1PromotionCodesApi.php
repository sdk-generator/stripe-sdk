<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetPromotionCodesResponse200, PostPromotionCodesBody, PostPromotionCodesPromotionCodeBody, PromotionCode
};
use \StripeSDK\Path\PromotionCodePath;
use \StripeSDK\Query\{ExpandQuery, GetPromotionCodesQuery};

final class V1PromotionCodesApi extends StripeSDK
{
    public static function get(
        ?GetPromotionCodesQuery $query = null,
        ?Connector $connector = null,
    ): GetPromotionCodesResponse200|Error|null {
        /** @var GetPromotionCodesResponse200|Error|null $result */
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
            responses: [200 => GetPromotionCodesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostPromotionCodesBody $body,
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
        PromotionCodePath $path,
        ?ExpandQuery $query = null,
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
        PromotionCodePath $path,
        PostPromotionCodesPromotionCodeBody|null $body = null,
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
