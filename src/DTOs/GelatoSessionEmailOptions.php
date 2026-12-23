<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GelatoSessionEmailOptions extends DTO
{
    public bool $require_verification;
}
