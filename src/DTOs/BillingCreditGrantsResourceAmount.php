<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class BillingCreditGrantsResourceAmount extends DTO
{
    public ?BillingCreditGrantsResourceMonetaryAmount $monetary;

    #[Wire('type')]
    public const string TYPE = 'monetary';
}
