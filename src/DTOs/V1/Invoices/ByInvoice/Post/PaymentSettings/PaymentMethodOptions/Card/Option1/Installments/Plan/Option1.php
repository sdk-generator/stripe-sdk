<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card\Option1\Installments\Plan;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodDetailsCardInstallmentsPlanInterval, PaymentMethodDetailsCardInstallmentsPlanType};

final class Option1 extends DTO
{
    public int $count;

    public PaymentMethodDetailsCardInstallmentsPlanInterval $interval;

    #[Required]
    public PaymentMethodDetailsCardInstallmentsPlanType $type;
}
