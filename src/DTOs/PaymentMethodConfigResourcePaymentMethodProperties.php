<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentMethodConfigResourcePaymentMethodProperties extends DTO
{
    #[Required]
    public bool $available;

    #[Required]
    public PaymentMethodConfigResourceDisplayPreference $display_preference;
}
