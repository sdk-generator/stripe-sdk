<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components\CustomerSheet;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\CustomerSessions\Post\Components\CustomerSheet\Features\PaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodRemove;

final class Features extends DTO
{
    public PaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public CustomerSessionResourceComponentsResourceCustomerSheetResourceFeaturesPaymentMethodRemove $payment_method_remove;
}
