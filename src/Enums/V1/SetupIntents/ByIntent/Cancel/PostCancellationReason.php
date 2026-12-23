<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Cancel;

enum PostCancellationReason: string
{
    case Abandoned = 'abandoned';
    case Duplicate = 'duplicate';
    case RequestedByCustomer = 'requested_by_customer';
}
