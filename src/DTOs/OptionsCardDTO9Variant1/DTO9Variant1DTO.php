<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsCardDTO9Variant1;

/**
 * subscription_payment_method_options_param
 */
final class DTO9Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'network' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\OptionsCardDTO9Variant1\MandateOptionsDTO $mandate_options;
    public \StripeSDK\Enums\OptionsCardDTO9Variant1\OptionsCardDTO9Variant1NetworkEnum $network {
        set {
            $this->assigning('network', $value);
            $this->network = $value;
        }
    }
    public \StripeSDK\Enums\OptionsCardDTO9Variant1\DSecureEnum $request_three_d_secure;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'network' => is_string($value) ? $this->network = \StripeSDK\Enums\OptionsCardDTO9Variant1\OptionsCardDTO9Variant1NetworkEnum::from($value) : parent::assignMember($name, $value),
            'request_three_d_secure' => is_string($value) ? $this->request_three_d_secure = \StripeSDK\Enums\OptionsCardDTO9Variant1\DSecureEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
