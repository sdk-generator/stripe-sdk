<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Payments;

final class AccountUnificationAccountControllerLosses extends DTO
{
    #[Required]
    public Payments $payments;
}
