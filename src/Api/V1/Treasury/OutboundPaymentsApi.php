<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\OutboundPayment;
use \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post;
use \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Get\Response200;
use \StripeSDK\Path\V1\Treasury\OutboundPayments\ById;
use \StripeSDK\Query\V1\Treasury\OutboundPayments\Get;
use \StripeSDK\Query\V1\Treasury\OutboundPayments\ById\Get as ByIdGet;

final class OutboundPaymentsApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/outbound_payments',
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
    ): OutboundPayment|Error|null {
        /** @var OutboundPayment|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/outbound_payments',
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
            responses: [200 => OutboundPayment::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): OutboundPayment|Error|null {
        /** @var OutboundPayment|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/outbound_payments/{id}',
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
            responses: [200 => OutboundPayment::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
