<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters;
use \StripeSDK\Enums\Status3;

final class PaymentPagesCheckoutSessionSavedPaymentMethodOptions extends DTO
{
    public ?PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters $allow_redisplay_filters;

    public ?Status3 $payment_method_remove;

    public ?Status3 $payment_method_save;
}
