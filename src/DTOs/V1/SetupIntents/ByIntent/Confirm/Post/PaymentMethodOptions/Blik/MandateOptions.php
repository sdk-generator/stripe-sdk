<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Blik;

use \SDKRuntime\Models\DTO;

final class MandateOptions extends DTO
{
    public int $expires_at;
}
