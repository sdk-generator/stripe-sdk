<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\InvoiceRenderingTemplates\ByTemplate;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, InvoiceRenderingTemplate};
use \StripeSDK\DTOs\V1\InvoiceRenderingTemplates\ByTemplate\Unarchive\Post;
use \StripeSDK\Path\V1\InvoiceRenderingTemplates\ByTemplate\Unarchive;

final class UnarchiveApi extends StripeSDK
{
    public static function postByTemplate(
        Unarchive $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): InvoiceRenderingTemplate|Error|null {
        /** @var InvoiceRenderingTemplate|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/invoice_rendering_templates/{template}/unarchive',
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
            responses: [200 => InvoiceRenderingTemplate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
