<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components\PaymentElement;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomerSessionsBodyComponentsPaymentElementFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\V1\CustomerSessions\Post\Components\PaymentElement\{
    FeaturesPaymentMethodRedisplay, FeaturesPaymentMethodRemove, FeaturesPaymentMethodSave,
    FeaturesPaymentMethodSaveUsage
};

final class Features extends DTO
{
    public PostCustomerSessionsBodyComponentsPaymentElementFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public FeaturesPaymentMethodRedisplay $payment_method_redisplay;

    public int $payment_method_redisplay_limit;

    public FeaturesPaymentMethodRemove $payment_method_remove;

    public FeaturesPaymentMethodSave $payment_method_save;

    public FeaturesPaymentMethodSaveUsage $payment_method_save_usage;
}
