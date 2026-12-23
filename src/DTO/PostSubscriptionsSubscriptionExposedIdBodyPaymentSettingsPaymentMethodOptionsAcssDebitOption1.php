<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\VerificationMethod;

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1 extends DTO
{
    public PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1MandateOptions $mandate_options;

    public VerificationMethod $verification_method;
}
