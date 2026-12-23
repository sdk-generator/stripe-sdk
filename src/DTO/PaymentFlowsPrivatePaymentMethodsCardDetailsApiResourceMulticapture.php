<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Status31;

final class PaymentFlowsPrivatePaymentMethodsCardDetailsApiResourceMulticapture extends DTO
{
    #[Required]
    public Status31 $status;
}
