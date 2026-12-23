<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetPaymentLinksResponse200, PaymentLink, PostPaymentLinksBody, PostPaymentLinksPaymentLinkBody
};
use \StripeSDK\Path\PaymentLinkPath;
use \StripeSDK\Query\{ExpandQuery, GetPaymentLinksQuery};

final class V1PaymentLinksApi extends StripeSDK
{
    public static function get(
        ?GetPaymentLinksQuery $query = null,
        ?Connector $connector = null,
    ): GetPaymentLinksResponse200|Error|null {
        /** @var GetPaymentLinksResponse200|Error|null $result */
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
            responses: [200 => GetPaymentLinksResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostPaymentLinksBody $body,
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
        PaymentLinkPath $path,
        ?ExpandQuery $query = null,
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
        PaymentLinkPath $path,
        PostPaymentLinksPaymentLinkBody|null $body = null,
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
