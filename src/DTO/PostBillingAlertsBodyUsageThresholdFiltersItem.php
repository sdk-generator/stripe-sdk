<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Wire};
use \SDKRuntime\Models\DTO;

final class PostBillingAlertsBodyUsageThresholdFiltersItem extends DTO
{
    #[Length(max: 5000)]
    public string $customer;

    #[Wire('type')]
    public const string TYPE = 'customer';
}
