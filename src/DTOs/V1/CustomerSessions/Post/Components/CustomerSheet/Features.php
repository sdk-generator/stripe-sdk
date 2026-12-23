<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components\CustomerSheet;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomerSessionsBodyComponentsCustomerSheetFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\PaymentMethodRemove;

final class Features extends DTO
{
    public PostCustomerSessionsBodyComponentsCustomerSheetFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public PaymentMethodRemove $payment_method_remove;
}
