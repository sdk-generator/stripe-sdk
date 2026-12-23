<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOptidf1dba8501995f48 extends DTO
{
    #[Required, Length(max: 5000)]
    public string $country;
}
