<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyPaymentMethodOptionsCardOption1Installments extends DTO
{
    public bool $enabled;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsCardOption1InstallmentsPlanOption1 $plan;
}
