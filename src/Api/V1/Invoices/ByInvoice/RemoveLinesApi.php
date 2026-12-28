<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Invoices\ByInvoice;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Invoice};
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\RemoveLines\Post;
use \StripeSDK\Path\V1\Invoices\ByInvoice\RemoveLines;

final class RemoveLinesApi extends StripeSDK
{
    public static function postByInvoice(
        RemoveLines $path,
        Post $body,
        ?Connector $connector = null,
    ): Invoice|Error|null {
        /** @var Invoice|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/invoices/{invoice}/remove_lines',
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
