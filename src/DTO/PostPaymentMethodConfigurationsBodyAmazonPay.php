<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyAmazonPay extends DTO
{
    public PostPaymentMethodConfigurationsBodyAmazonPayDisplayPreference $display_preference;
}
