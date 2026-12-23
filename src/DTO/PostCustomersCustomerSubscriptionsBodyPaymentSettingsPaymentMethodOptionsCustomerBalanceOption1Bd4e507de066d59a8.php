<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1Bd4e507de066d59a8 extends DTO
{
    #[Required, Length(max: 5000)]
    public string $country;
}
