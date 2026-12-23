<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomerSessionsBodyComponentsCustomerSheetFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\Status3;

final class PostCustomerSessionsBodyComponentsCustomerSheetFeatures extends DTO
{
    public PostCustomerSessionsBodyComponentsCustomerSheetFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public Status3 $payment_method_remove;
}
