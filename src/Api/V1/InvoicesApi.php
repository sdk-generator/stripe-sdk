<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedInvoice, Error, Invoice};
use \StripeSDK\DTOs\V1\Invoices\Post;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post as ByInvoicePost;
use \StripeSDK\DTOs\V1\Invoices\Get\Response200;
use \StripeSDK\Path\V1\Invoices\ByInvoice;
use \StripeSDK\Query\V1\Invoices\Get;
use \StripeSDK\Query\V1\Invoices\ByInvoice\Get as ByInvoiceGet;

final class InvoicesApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post|null $body = null,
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
        ByInvoice $path,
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
        ByInvoice $path,
        ?ByInvoiceGet $query = null,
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
        ByInvoice $path,
        ByInvoicePost|null $body = null,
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
