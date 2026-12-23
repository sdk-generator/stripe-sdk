<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PendingInvoiceItemsBehavior: string
{
    case Exclude = 'exclude';
    case IncludeModel = 'include';
}
