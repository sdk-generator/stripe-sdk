<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CustomerBalanceCustomerBalanceSettingsReconciliationMode: string
{
    case Automatic = 'automatic';
    case Manual = 'manual';
}
