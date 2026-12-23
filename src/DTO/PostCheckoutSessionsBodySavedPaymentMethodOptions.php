<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters;
use \StripeSDK\Enums\{PaymentMethodRemove, PaymentMethodSave};

final class PostCheckoutSessionsBodySavedPaymentMethodOptions extends DTO
{
    public PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters $allow_redisplay_filters;

    public PaymentMethodRemove $payment_method_remove;

    public PaymentMethodSave $payment_method_save;
}
