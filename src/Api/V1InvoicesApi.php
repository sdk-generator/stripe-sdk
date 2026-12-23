<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{DeletedInvoice, Error, GetInvoicesResponse200, Invoice, PostInvoicesBody, PostInvoicesInvoiceBody};
use \StripeSDK\Path\InvoicePath;
use \StripeSDK\Query\{ExpandQuery, GetInvoicesQuery};

final class V1InvoicesApi extends StripeSDK
{
    public static function get(
        ?GetInvoicesQuery $query = null,
        ?Connector $connector = null,
    ): GetInvoicesResponse200|Error|null {
        /** @var GetInvoicesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoices',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetInvoicesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostInvoicesBody|null $body = null,
        ?Connector $connector = null,
    ): Invoice|Error|null {
        /** @var Invoice|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/invoices',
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
            responses: [200 => Invoice::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByInvoice(
        InvoicePath $path,
        ?Connector $connector = null,
    ): DeletedInvoice|Error|null {
        /** @var DeletedInvoice|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/invoices/{invoice}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedInvoice::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByInvoice(
        InvoicePath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Invoice|Error|null {
        /** @var Invoice|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoices/{invoice}',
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
            responses: [200 => Invoice::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByInvoice(
        InvoicePath $path,
        PostInvoicesInvoiceBody|null $body = null,
        ?Connector $connector = null,
    ): Invoice|Error|null {
        /** @var Invoice|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/invoices/{invoice}',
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
            responses: [200 => Invoice::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
