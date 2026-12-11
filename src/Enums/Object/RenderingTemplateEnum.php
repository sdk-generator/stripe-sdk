<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - invoice_rendering_template.Object
 */
enum RenderingTemplateEnum: string
{
    case InvoiceRenderingTemplate = 'invoice_rendering_template';
}
