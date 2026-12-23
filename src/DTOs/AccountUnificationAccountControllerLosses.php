<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AccountUnificationAccountControllerLossesPayments;

final class AccountUnificationAccountControllerLosses extends DTO
{
    #[Required]
    public AccountUnificationAccountControllerLossesPayments $payments;
}
