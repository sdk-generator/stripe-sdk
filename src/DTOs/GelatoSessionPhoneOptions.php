<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GelatoSessionPhoneOptions extends DTO
{
    public bool $require_verification;
}
