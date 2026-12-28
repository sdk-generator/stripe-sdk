<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankConnectionsResourceAccountStatusDetailsApiResourceActiveStatusDetailsAction: string
{
    case None = 'none';
    case RelinkRequired = 'relink_required';
}
