<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Reason13: string
{
    case Duplicate = 'duplicate';
    case Fraudulent = 'fraudulent';
    case RequestedByCustomer = 'requested_by_customer';
}
