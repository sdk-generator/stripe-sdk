<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, InvoicePayment};
use \StripeSDK\DTOs\V1\InvoicePayments\Get\Response200;
use \StripeSDK\Path\V1\InvoicePayments\ByInvoicePayment;
use \StripeSDK\Query\V1\InvoicePayments\Get;
use \StripeSDK\Query\V1\InvoicePayments\ByInvoicePayment\Get as ByInvoicePaymentGet;

final class InvoicePaymentsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoice_payments',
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

    public static function getByInvoicePayment(
        ByInvoicePayment $path,
        ?ByInvoicePaymentGet $query = null,
        ?Connector $connector = null,
    ): InvoicePayment|Error|null {
        /** @var InvoicePayment|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoice_payments/{invoice_payment}',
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
            responses: [200 => InvoicePayment::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
