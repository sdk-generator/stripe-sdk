<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodDetailsCardInstallmentsPlanInterval, PaymentMethodDetailsCardInstallmentsPlanType};

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceInstallmentPlan extends DTO
{
    public ?int $count;

    public ?PaymentMethodDetailsCardInstallmentsPlanInterval $interval;

    #[Required]
    public PaymentMethodDetailsCardInstallmentsPlanType $type;
}
