<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class TopupResourceUsBankAccount extends DTO
{
    #[Wire('network')]
    public const string NETWORK = 'ach';
}
