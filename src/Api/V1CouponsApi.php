<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Coupon, DeletedCoupon, Error, GetCouponsResponse200, PostCouponsBody, PostCouponsCouponBody};
use \StripeSDK\Path\CouponPath;
use \StripeSDK\Query\{ExpandQuery, GetCouponsQuery};

final class V1CouponsApi extends StripeSDK
{
    public static function get(
        ?GetCouponsQuery $query = null,
        ?Connector $connector = null,
    ): GetCouponsResponse200|Error|null {
        /** @var GetCouponsResponse200|Error|null $result */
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
            responses: [200 => GetCouponsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostCouponsBody|null $body = null,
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
        CouponPath $path,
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
        CouponPath $path,
        ?ExpandQuery $query = null,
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
        CouponPath $path,
        PostCouponsCouponBody|null $body = null,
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
