<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    SubscriptionPaymentMethodOptionsMandateOptionsPixAmountIncludesIof,
    SubscriptionPaymentMethodOptionsMandateOptionsPixPaymentSchedule
};

final class SubscriptionPaymentMethodOptionsMandateOptionsPix extends DTO
{
    public ?int $amount;

    public ?SubscriptionPaymentMethodOptionsMandateOptionsPixAmountIncludesIof $amount_includes_iof;

    #[Length(max: 5000), NullableField]
    public ?string $end_date;

    public ?SubscriptionPaymentMethodOptionsMandateOptionsPixPaymentSchedule $payment_schedule;
}
