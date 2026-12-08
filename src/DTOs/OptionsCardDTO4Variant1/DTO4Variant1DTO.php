<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsCardDTO4Variant1;

/**
 * invoice_payment_method_options_param
 */
final class DTO4Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\OptionsCardDTO4Variant1\OptionsCardDTO4Variant1InstallmentsDTO $installments;
    public \StripeSDK\Enums\OptionsCardDTO4Variant1\DSecureEnum $request_three_d_secure;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'request_three_d_secure' => is_string($value) ? $this->request_three_d_secure = \StripeSDK\Enums\OptionsCardDTO4Variant1\DSecureEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
