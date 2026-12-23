<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostBillingCreditGrantsBodyAmount extends DTO
{
    public PostBillingCreditGrantsBodyAmountMonetary $monetary;

    #[Wire('type')]
    public const string TYPE = 'monetary';
}
