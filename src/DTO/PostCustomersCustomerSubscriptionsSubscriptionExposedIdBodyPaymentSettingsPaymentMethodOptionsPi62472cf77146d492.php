<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AmountIncludesIof, PaymentSchedule3};

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsPi62472cf77146d492 extends DTO
{
    public int $amount;

    public AmountIncludesIof $amount_includes_iof;

    #[Length(max: 5000)]
    public string $end_date;

    public PaymentSchedule3 $payment_schedule;
}
