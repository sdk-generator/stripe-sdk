<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters;
use \StripeSDK\Enums\{PaymentMethodRemove, PaymentMethodSave};

final class PaymentPagesCheckoutSessionSavedPaymentMethodOptions extends DTO
{
    public ?PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters $allow_redisplay_filters;

    public ?PaymentMethodRemove $payment_method_remove;

    public ?PaymentMethodSave $payment_method_save;
}
