<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, InvoiceRenderingTemplate, PostInvoiceRenderingTemplatesTemplateUnarchiveBody};
use \StripeSDK\Path\TemplatePath;

final class V1InvoiceRenderingTemplatesUnarchiveApi extends StripeSDK
{
    public static function postByTemplate(
        TemplatePath $path,
        PostInvoiceRenderingTemplatesTemplateUnarchiveBody|null $body = null,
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
