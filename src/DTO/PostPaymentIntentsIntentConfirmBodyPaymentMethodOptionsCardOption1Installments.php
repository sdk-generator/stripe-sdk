<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1Installments extends DTO
{
    public bool $enabled;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1InstallmentsPlanOption1 $plan;
}
