<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingMeter, Error, GetBillingMetersResponse200, PostBillingMetersBody, PostBillingMetersIdBody};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetBillingMetersQuery};

final class V1BillingMetersApi extends StripeSDK
{
    public static function get(
        ?GetBillingMetersQuery $query = null,
        ?Connector $connector = null,
    ): GetBillingMetersResponse200|Error|null {
        /** @var GetBillingMetersResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/meters',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetBillingMetersResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostBillingMetersBody $body,
        ?Connector $connector = null,
    ): BillingMeter|Error|null {
        /** @var BillingMeter|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/meters',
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
            responses: [200 => BillingMeter::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BillingMeter|Error|null {
        /** @var BillingMeter|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/meters/{id}',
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
            responses: [200 => BillingMeter::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb7a765a9 $path,
        PostBillingMetersIdBody|null $body = null,
        ?Connector $connector = null,
    ): BillingMeter|Error|null {
        /** @var BillingMeter|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/meters/{id}',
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
            responses: [200 => BillingMeter::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
