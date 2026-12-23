<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomerSessionsBodyComponentsPaymentElementFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\{SetupFutureUsage4, Status3};

final class PostCustomerSessionsBodyComponentsPaymentElementFeatures extends DTO
{
    public PostCustomerSessionsBodyComponentsPaymentElementFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public Status3 $payment_method_redisplay;

    public int $payment_method_redisplay_limit;

    public Status3 $payment_method_remove;

    public Status3 $payment_method_save;

    public SetupFutureUsage4 $payment_method_save_usage;
}
