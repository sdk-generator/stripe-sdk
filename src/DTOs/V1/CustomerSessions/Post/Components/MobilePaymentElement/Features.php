<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components\MobilePaymentElement;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomerSessionsBodyComponentsMobilePaymentElementFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\V1\CustomerSessions\Post\Components\MobilePaymentElement\{
    FeaturesPaymentMethodRedisplay, FeaturesPaymentMethodRemove, FeaturesPaymentMethodSave,
    FeaturesPaymentMethodSaveAllowRedisplayOverride
};

final class Features extends DTO
{
    public PostCustomerSessionsBodyComponentsMobilePaymentElementFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public FeaturesPaymentMethodRedisplay $payment_method_redisplay;

    public FeaturesPaymentMethodRemove $payment_method_remove;

    public FeaturesPaymentMethodSave $payment_method_save;

    public FeaturesPaymentMethodSaveAllowRedisplayOverride $payment_method_save_allow_redisplay_override;
}
