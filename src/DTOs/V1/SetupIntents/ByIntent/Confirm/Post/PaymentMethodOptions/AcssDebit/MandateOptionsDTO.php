<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit;

/**
 * setup_intent_payment_method_options_mandate_options_param
 */
final class MandateOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'interval_description' => [
            'maxLength' => 500,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $custom_mandate_url;
    public \StripeSDK\Collections\DefaultForEnumArray $default_for;
    public string $interval_description {
        set {
            $this->assigning('interval_description', $value);
            $this->interval_description = $value;
        }
    }
    public \StripeSDK\Enums\PaymentSchedule\DebitMandateOptionsEnum $payment_schedule;
    public \StripeSDK\Enums\TransactionTypeEnum $transaction_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom_mandate_url' => $value === '' ? $this->custom_mandate_url = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->custom_mandate_url = $value : parent::assignMember($name, $value)),
            'interval_description' => is_string($value) ? $this->interval_description = $value : parent::assignMember($name, $value),
            'payment_schedule' => is_string($value) ? $this->payment_schedule = \StripeSDK\Enums\PaymentSchedule\DebitMandateOptionsEnum::from($value) : parent::assignMember($name, $value),
            'transaction_type' => is_string($value) ? $this->transaction_type = \StripeSDK\Enums\TransactionTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
