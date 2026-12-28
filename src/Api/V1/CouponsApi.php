<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Coupon, DeletedCoupon, Error};
use \StripeSDK\DTOs\V1\Coupons\Post;
use \StripeSDK\DTOs\V1\Coupons\ByCoupon\Post as ByCouponPost;
use \StripeSDK\DTOs\V1\Coupons\Get\Response200;
use \StripeSDK\Path\V1\Coupons\ByCoupon;
use \StripeSDK\Query\V1\Coupons\Get;
use \StripeSDK\Query\V1\Coupons\ByCoupon\Get as ByCouponGet;

final class CouponsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/coupons',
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
        Post|null $body = null,
        ?Connector $connector = null,
    ): Coupon|Error|null {
        /** @var Coupon|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/coupons',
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
            responses: [200 => Coupon::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByCoupon(
        ByCoupon $path,
        ?Connector $connector = null,
    ): DeletedCoupon|Error|null {
        /** @var DeletedCoupon|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/coupons/{coupon}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedCoupon::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCoupon(
        ByCoupon $path,
        ?ByCouponGet $query = null,
        ?Connector $connector = null,
    ): Coupon|Error|null {
        /** @var Coupon|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/coupons/{coupon}',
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
            responses: [200 => Coupon::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCoupon(
        ByCoupon $path,
        ByCouponPost|null $body = null,
        ?Connector $connector = null,
    ): Coupon|Error|null {
        /** @var Coupon|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/coupons/{coupon}',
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
            responses: [200 => Coupon::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
