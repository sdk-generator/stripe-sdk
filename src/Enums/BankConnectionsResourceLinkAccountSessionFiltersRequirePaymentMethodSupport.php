<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankConnectionsResourceLinkAccountSessionFiltersRequirePaymentMethodSupport: string
{
    case All = 'all';
    case AtLeastOne = 'at_least_one';
    case None = 'none';
}
