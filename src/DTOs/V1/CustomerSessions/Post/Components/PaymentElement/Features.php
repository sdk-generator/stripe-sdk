<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components\PaymentElement;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomerSessionsBodyComponentsPaymentElementFeaturesPaymentMethodAllowRedisplayFilters;
use \StripeSDK\Enums\{PaymentMethodRedisplay, PaymentMethodRemove, PaymentMethodSave, PaymentMethodSaveUsage};

final class Features extends DTO
{
    public PostCustomerSessionsBodyComponentsPaymentElementFeaturesPaymentMethodAllowRedisplayFilters $payment_method_allow_redisplay_filters;

    public PaymentMethodRedisplay $payment_method_redisplay;

    public int $payment_method_redisplay_limit;

    public PaymentMethodRemove $payment_method_remove;

    public PaymentMethodSave $payment_method_save;

    public PaymentMethodSaveUsage $payment_method_save_usage;
}
