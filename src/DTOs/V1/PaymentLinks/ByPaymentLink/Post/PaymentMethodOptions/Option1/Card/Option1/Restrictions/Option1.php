<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Option1\Card\Option1\Restrictions;

use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    /** @var string|array<array-key, mixed> */
    public string|array $brands_blocked;
}
