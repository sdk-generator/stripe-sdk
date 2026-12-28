<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\ByInvoice\RemoveLines\Post\Lines;

enum ItemBehavior: string
{
    case Delete = 'delete';
    case Unassign = 'unassign';
}
