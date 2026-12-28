<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedInvoiceitem, Error, Invoiceitem};
use \StripeSDK\DTOs\V1\Invoiceitems\Post;
use \StripeSDK\DTOs\V1\Invoiceitems\ByInvoiceitem\Post as ByInvoiceitemPost;
use \StripeSDK\DTOs\V1\Invoiceitems\Get\Response200;
use \StripeSDK\Path\V1\Invoiceitems\ByInvoiceitem;
use \StripeSDK\Query\V1\Invoiceitems\Get;
use \StripeSDK\Query\V1\Invoiceitems\ByInvoiceitem\Get as ByInvoiceitemGet;

final class InvoiceitemsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoiceitems',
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
    ): Invoiceitem|Error|null {
        /** @var Invoiceitem|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/invoiceitems',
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
            responses: [200 => Invoiceitem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByInvoiceitem(
        ByInvoiceitem $path,
        ?Connector $connector = null,
    ): DeletedInvoiceitem|Error|null {
        /** @var DeletedInvoiceitem|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/invoiceitems/{invoiceitem}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedInvoiceitem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByInvoiceitem(
        ByInvoiceitem $path,
        ?ByInvoiceitemGet $query = null,
        ?Connector $connector = null,
    ): Invoiceitem|Error|null {
        /** @var Invoiceitem|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoiceitems/{invoiceitem}',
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
            responses: [200 => Invoiceitem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByInvoiceitem(
        ByInvoiceitem $path,
        ByInvoiceitemPost|null $body = null,
        ?Connector $connector = null,
    ): Invoiceitem|Error|null {
        /** @var Invoiceitem|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/invoiceitems/{invoiceitem}',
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
            responses: [200 => Invoiceitem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
