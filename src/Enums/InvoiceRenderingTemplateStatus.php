<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoiceRenderingTemplateStatus: string
{
    case Active = 'active';
    case Archived = 'archived';
}
