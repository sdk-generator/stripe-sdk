<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Network5, RequestThreeDSecure};

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsCardOption1 extends DTO
{
    public PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsCardOption1MandateOptions $mandate_options;

    #[Length(max: 5000)]
    public Network5 $network;

    public RequestThreeDSecure $request_three_d_secure;
}
