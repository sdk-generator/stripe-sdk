<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CreditNoteReason: string
{
    case Duplicate = 'duplicate';
    case Fraudulent = 'fraudulent';
    case OrderChange = 'order_change';
    case ProductUnsatisfactory = 'product_unsatisfactory';
}
