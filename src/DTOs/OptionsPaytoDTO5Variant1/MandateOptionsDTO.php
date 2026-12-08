<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsPaytoDTO5Variant1;

/**
 * payment_intent_payment_method_options_mandate_options_param
 */
final class MandateOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\OptionsPaytoDTO5Variant1\MandateOptions\OptionsAmountDTO $amount;
    public \StripeSDK\Enums\OptionsPaytoDTO5Variant1\MandateOptions\AmountTypeEnum $amount_type;
    public \StripeSDK\DTOs\OptionsPaytoDTO5Variant1\MandateOptions\EndDateDTO $end_date;
    public \StripeSDK\Enums\OptionsPaytoDTO5Variant1\MandateOptions\PaymentScheduleEnum $payment_schedule;
    public \StripeSDK\DTOs\OptionsPaytoDTO5Variant1\MandateOptions\PerPeriodDTO $payments_per_period;
    public \StripeSDK\Enums\OptionsPaytoDTO5Variant1\MandateOptions\OptionsPurposeEnum $purpose;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount_type' => is_string($value) ? $this->amount_type = \StripeSDK\Enums\OptionsPaytoDTO5Variant1\MandateOptions\AmountTypeEnum::from($value) : parent::assignMember($name, $value),
            'payment_schedule' => is_string($value) ? $this->payment_schedule = \StripeSDK\Enums\OptionsPaytoDTO5Variant1\MandateOptions\PaymentScheduleEnum::from($value) : parent::assignMember($name, $value),
            'purpose' => is_string($value) ? $this->purpose = \StripeSDK\Enums\OptionsPaytoDTO5Variant1\MandateOptions\OptionsPurposeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
