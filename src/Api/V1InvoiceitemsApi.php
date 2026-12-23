<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedInvoiceitem, Error, GetInvoiceitemsResponse200, Invoiceitem, PostInvoiceitemsBody,
    PostInvoiceitemsInvoiceitemBody
};
use \StripeSDK\Path\InvoiceitemPath;
use \StripeSDK\Query\{ExpandQuery, GetInvoiceitemsQuery};

final class V1InvoiceitemsApi extends StripeSDK
{
    public static function get(
        ?GetInvoiceitemsQuery $query = null,
        ?Connector $connector = null,
    ): GetInvoiceitemsResponse200|Error|null {
        /** @var GetInvoiceitemsResponse200|Error|null $result */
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
            responses: [200 => GetInvoiceitemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostInvoiceitemsBody|null $body = null,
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
        InvoiceitemPath $path,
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
        InvoiceitemPath $path,
        ?ExpandQuery $query = null,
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
        InvoiceitemPath $path,
        PostInvoiceitemsInvoiceitemBody|null $body = null,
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
