<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsCardOption1Installments extends DTO
{
    public bool $enabled;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsCardOption1InstallmentsPlanOption1 $plan;
}
