<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters;
use \StripeSDK\Enums\{PaymentMethodRemove, PaymentMethodSave};

final class SavedPaymentMethodOptions extends DTO
{
    public PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters $allow_redisplay_filters;

    public PaymentMethodRemove $payment_method_remove;

    public PaymentMethodSave $payment_method_save;
}
