<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type12: string
{
    case InvoiceItemDetails = 'invoice_item_details';
    case SubscriptionItemDetails = 'subscription_item_details';
}
