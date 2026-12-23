<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, InvoiceRenderingTemplate};
use \StripeSDK\DTOs\V1\InvoiceRenderingTemplates\Get\Response200;
use \StripeSDK\Path\TemplatePath;
use \StripeSDK\Query\{GetInvoiceRenderingTemplatesQuery, GetInvoiceRenderingTemplatesTemplateQuery};

final class V1InvoiceRenderingTemplatesApi extends StripeSDK
{
    public static function get(
        ?GetInvoiceRenderingTemplatesQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoice_rendering_templates',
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

    public static function getByTemplate(
        TemplatePath $path,
        ?GetInvoiceRenderingTemplatesTemplateQuery $query = null,
        ?Connector $connector = null,
    ): InvoiceRenderingTemplate|Error|null {
        /** @var InvoiceRenderingTemplate|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoice_rendering_templates/{template}',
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
            responses: [200 => InvoiceRenderingTemplate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
