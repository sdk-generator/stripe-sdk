<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSubscriptionsBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\DTOs\V1\Subscriptions\Post\PaymentSettings\PaymentMethodOptions;
use \StripeSDK\Enums\SaveDefaultPaymentMethod;

final class PaymentSettings extends DTO
{
    public PaymentMethodOptions $payment_method_options;

    public PostSubscriptionsBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;

    public SaveDefaultPaymentMethod $save_default_payment_method;
}
