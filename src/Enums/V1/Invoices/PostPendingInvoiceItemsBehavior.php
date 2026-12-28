<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices;

enum PostPendingInvoiceItemsBehavior: string
{
    case Exclude = 'exclude';
    case IncludeModel = 'include';
}
