<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostTopupsBodyPaymentMethodOptionsUsBankAccount extends DTO
{
    #[Wire('network')]
    public const string NETWORK = 'ach';
}
