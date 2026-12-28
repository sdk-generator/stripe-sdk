<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Invoices\ByInvoice;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, LineItem};
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Lines\ByLineItemId\Post;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Lines\Get\Response200;
use \StripeSDK\Path\V1\Invoices\ByInvoice\Lines;
use \StripeSDK\Path\V1\Invoices\ByInvoice\Lines\ByLineItemId;
use \StripeSDK\Query\V1\Invoices\ByInvoice\Lines\Get;

final class LinesApi extends StripeSDK
{
    public static function getByInvoice(
        Lines $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByInvoiceAndLineItemId(
        ByLineItemId $path,
        Post|null $body = null,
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
