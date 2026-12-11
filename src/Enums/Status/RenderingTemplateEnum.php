<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the template, one of `active` or `archived`.
 *
 * Used by:
 * - invoice_rendering_template.Status
 * - V1.InvoiceRenderingTemplates.Get.Query.Status
 */
enum RenderingTemplateEnum: string
{
    case Active = 'active';
    case Archived = 'archived';
}
