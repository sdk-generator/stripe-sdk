<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class ThresholdsResourceUsageAlertFilter extends DTO
{
    public string|Customer|null $customer;

    #[Wire('type')]
    public const string TYPE = 'customer';
}
