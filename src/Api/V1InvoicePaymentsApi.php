<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetInvoicePaymentsResponse200, InvoicePayment};
use \StripeSDK\Path\InvoicePaymentPath;
use \StripeSDK\Query\{ExpandQuery, GetInvoicePaymentsQuery};

final class V1InvoicePaymentsApi extends StripeSDK
{
    public static function get(
        ?GetInvoicePaymentsQuery $query = null,
        ?Connector $connector = null,
    ): GetInvoicePaymentsResponse200|Error|null {
        /** @var GetInvoicePaymentsResponse200|Error|null $result */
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
            responses: [200 => GetInvoicePaymentsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByInvoicePayment(
        InvoicePaymentPath $path,
        ?ExpandQuery $query = null,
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
