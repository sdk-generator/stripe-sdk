<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationMethod;

final class PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1 extends DTO
{
    public PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1MandateOptions $mandate_options;

    public VerificationMethod $verification_method;
}
