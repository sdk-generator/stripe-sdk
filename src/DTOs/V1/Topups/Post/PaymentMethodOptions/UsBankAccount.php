<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Topups\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class UsBankAccount extends DTO
{
    #[Wire('network')]
    public const string NETWORK = 'ach';
}
