<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetInvoicesInvoiceLinesResponse200, LineItem, PostInvoicesInvoiceLinesLineItemIdBody};
use \StripeSDK\Path\{InvoiceLineItemIdPath, InvoicePath};
use \StripeSDK\Query\EndingBeforeExpandLimitStartingAfterQuery0407303d;

final class V1InvoicesLinesApi extends StripeSDK
{
    public static function getByInvoice(
        InvoicePath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetInvoicesInvoiceLinesResponse200|Error|null {
        /** @var GetInvoicesInvoiceLinesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoices/{invoice}/lines',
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
            responses: [200 => GetInvoicesInvoiceLinesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByInvoiceAndLineItemId(
        InvoiceLineItemIdPath $path,
        PostInvoicesInvoiceLinesLineItemIdBody|null $body = null,
        ?Connector $connector = null,
    ): LineItem|Error|null {
        /** @var LineItem|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/invoices/{invoice}/lines/{line_item_id}',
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
            responses: [200 => LineItem::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
