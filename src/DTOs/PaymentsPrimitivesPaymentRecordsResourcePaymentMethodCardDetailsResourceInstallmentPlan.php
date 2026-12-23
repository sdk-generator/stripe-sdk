<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Interval3, Type54};

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceInstallmentPlan extends DTO
{
    public ?int $count;

    public ?Interval3 $interval;

    #[Required]
    public Type54 $type;
}
