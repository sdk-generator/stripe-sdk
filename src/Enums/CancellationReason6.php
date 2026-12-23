<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CancellationReason6: string
{
    case Abandoned = 'abandoned';
    case Duplicate = 'duplicate';
    case Fraudulent = 'fraudulent';
    case RequestedByCustomer = 'requested_by_customer';
}
