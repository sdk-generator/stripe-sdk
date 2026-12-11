<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto;

/**
 * setup_intent_payment_method_options_mandate_options_param
 */
final class MandateOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'end_date' => [
            'maxLength' => 5000,
        ],
        'start_date' => [
            'maxLength' => 5000,
        ],
    ];

    public int|\SDKGenerator\Runtime\Clear $amount;
    public \StripeSDK\Enums\AmountType\MandateOptionsEnum $amount_type;
    public string|\SDKGenerator\Runtime\Clear $end_date {
        set {
            $this->assigning('end_date', $value);
            $this->end_date = $value;
        }
    }
    public \StripeSDK\Enums\PaymentSchedule\PaytoMandateOptionsEnum $payment_schedule;
    public int|\SDKGenerator\Runtime\Clear $payments_per_period;
    public \StripeSDK\Enums\Purpose\MandateOptionsEnum $purpose;
    public string|\SDKGenerator\Runtime\Clear $start_date {
        set {
            $this->assigning('start_date', $value);
            $this->start_date = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value === '' ? $this->amount = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->amount = $value : parent::assignMember($name, $value)),
            'amount_type' => is_string($value) ? $this->amount_type = \StripeSDK\Enums\AmountType\MandateOptionsEnum::from($value) : parent::assignMember($name, $value),
            'end_date' => $value === '' ? $this->end_date = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->end_date = $value : parent::assignMember($name, $value)),
            'payment_schedule' => is_string($value) ? $this->payment_schedule = \StripeSDK\Enums\PaymentSchedule\PaytoMandateOptionsEnum::from($value) : parent::assignMember($name, $value),
            'payments_per_period' => $value === '' ? $this->payments_per_period = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->payments_per_period = $value : parent::assignMember($name, $value)),
            'purpose' => is_string($value) ? $this->purpose = \StripeSDK\Enums\Purpose\MandateOptionsEnum::from($value) : parent::assignMember($name, $value),
            'start_date' => $value === '' ? $this->start_date = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->start_date = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
