<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ClimateRemovalsBeneficiary extends DTO
{
    #[Required, Length(max: 5000)]
    public string $public_name;
}
