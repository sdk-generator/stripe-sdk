<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentMethodOptionsCardInstallmentsAvailablePlans;

final class PaymentMethodOptionsCardInstallments extends DTO
{
    public ?PaymentMethodOptionsCardInstallmentsAvailablePlans $available_plans;

    #[Required]
    public bool $enabled;

    public ?PaymentMethodDetailsCardInstallmentsPlan $plan;
}
