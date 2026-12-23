<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters;
use \StripeSDK\Enums\Status3;

final class PostCheckoutSessionsBodySavedPaymentMethodOptions extends DTO
{
    public PostCheckoutSessionsBodySavedPaymentMethodOptionsAllowRedisplayFilters $allow_redisplay_filters;

    public Status3 $payment_method_remove;

    public Status3 $payment_method_save;
}
