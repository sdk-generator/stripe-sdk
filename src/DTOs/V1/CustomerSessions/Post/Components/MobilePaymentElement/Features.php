<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components\MobilePaymentElement;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomerSessionsBodyComponentsMobilePaymentElementFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\{
    PaymentMethodRedisplay, PaymentMethodRemove, PaymentMethodSave, PaymentMethodSaveAllowRedisplayOverride
};

final class Features extends DTO
{
    public PostCustomerSessionsBodyComponentsMobilePaymentElementFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public PaymentMethodRedisplay $payment_method_redisplay;

    public PaymentMethodRemove $payment_method_remove;

    public PaymentMethodSave $payment_method_save;

    public PaymentMethodSaveAllowRedisplayOverride $payment_method_save_allow_redisplay_override;
}
