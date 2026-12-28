<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentMethodDetailsCardInstallmentsPlanArray;

final class PaymentMethodOptionsCardInstallments extends DTO
{
    public ?PaymentMethodDetailsCardInstallmentsPlanArray $available_plans;

    #[Required]
    public bool $enabled;

    public ?PaymentMethodDetailsCardInstallmentsPlan $plan;
}
