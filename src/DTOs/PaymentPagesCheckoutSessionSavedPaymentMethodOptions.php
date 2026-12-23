<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters;
use \StripeSDK\Enums\{
    PaymentPagesCheckoutSessionSavedPaymentMethodOptionsPaymentMethodRemove,
    PaymentPagesCheckoutSessionSavedPaymentMethodOptionsPaymentMethodSave
};

final class PaymentPagesCheckoutSessionSavedPaymentMethodOptions extends DTO
{
    public ?PaymentPagesCheckoutSessionSavedPaymentMethodOptionsAllowRedisplayFilters $allow_redisplay_filters;

    public ?PaymentPagesCheckoutSessionSavedPaymentMethodOptionsPaymentMethodRemove $payment_method_remove;

    public ?PaymentPagesCheckoutSessionSavedPaymentMethodOptionsPaymentMethodSave $payment_method_save;
}
