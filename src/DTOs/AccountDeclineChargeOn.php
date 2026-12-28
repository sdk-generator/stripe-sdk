<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AccountDeclineChargeOn extends DTO
{
    #[Required]
    public bool $avs_failure;

    #[Required]
    public bool $cvc_failure;
}
