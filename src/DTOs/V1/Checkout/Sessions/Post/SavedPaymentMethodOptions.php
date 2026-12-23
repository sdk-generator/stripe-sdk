<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\{
    SavedPaymentMethodOptionsPaymentMethodRemove, SavedPaymentMethodOptionsPaymentMethodSave
};

final class SavedPaymentMethodOptions extends DTO
{
    public PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters $allow_redisplay_filters;

    public SavedPaymentMethodOptionsPaymentMethodRemove $payment_method_remove;

    public SavedPaymentMethodOptionsPaymentMethodSave $payment_method_save;
}
