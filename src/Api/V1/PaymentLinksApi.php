<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentLink};
use \StripeSDK\DTOs\V1\PaymentLinks\Post;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post as ByPaymentLinkPost;
use \StripeSDK\DTOs\V1\PaymentLinks\Get\Response200;
use \StripeSDK\Path\V1\PaymentLinks\ByPaymentLink;
use \StripeSDK\Query\V1\PaymentLinks\Get;
use \StripeSDK\Query\V1\PaymentLinks\ByPaymentLink\Get as ByPaymentLinkGet;

final class PaymentLinksApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_links',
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
    ): PaymentLink|Error|null {
        /** @var PaymentLink|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_links',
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
            responses: [200 => PaymentLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPaymentLink(
        ByPaymentLink $path,
        ?ByPaymentLinkGet $query = null,
        ?Connector $connector = null,
    ): PaymentLink|Error|null {
        /** @var PaymentLink|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_links/{payment_link}',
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
            responses: [200 => PaymentLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByPaymentLink(
        ByPaymentLink $path,
        ByPaymentLinkPost|null $body = null,
        ?Connector $connector = null,
    ): PaymentLink|Error|null {
        /** @var PaymentLink|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_links/{payment_link}',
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
            responses: [200 => PaymentLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
