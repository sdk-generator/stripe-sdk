<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Required as Required2;

final class PaymentPagesCheckoutSessionTaxIdCollection extends DTO
{
    #[Required]
    public bool $enabled;

    #[Required]
    public Required2 $required;
}
