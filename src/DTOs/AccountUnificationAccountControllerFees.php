<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Payer;

final class AccountUnificationAccountControllerFees extends DTO
{
    #[Required]
    public Payer $payer;
}
