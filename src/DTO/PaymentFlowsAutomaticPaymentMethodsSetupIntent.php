<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmountIncludesIof;

final class PaymentFlowsAutomaticPaymentMethodsSetupIntent extends DTO
{
    public AmountIncludesIof $allow_redirects;

    public ?bool $enabled;
}
