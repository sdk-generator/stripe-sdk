<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Pix\Option1;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CheckoutPixPaymentMethodOptionsAmountIncludesIof, MandatePixPaymentSchedule};

final class MandateOptions extends DTO
{
    public int $amount;

    public CheckoutPixPaymentMethodOptionsAmountIncludesIof $amount_includes_iof;

    #[Length(max: 5000)]
    public string $end_date;

    public MandatePixPaymentSchedule $payment_schedule;
}
