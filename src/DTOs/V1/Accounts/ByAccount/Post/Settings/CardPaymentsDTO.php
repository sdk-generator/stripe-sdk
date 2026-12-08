<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

/**
 * card_payments_settings_specs
 */
final class CardPaymentsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'statement_descriptor_prefix' => [
            'maxLength' => 10,
        ],
    ];

    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\CardPayments\DeclineOnDTO $decline_on;
    public string $statement_descriptor_prefix {
        set {
            $this->assigning('statement_descriptor_prefix', $value);
            $this->statement_descriptor_prefix = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\CardPayments\PrefixKanaDTO $statement_descriptor_prefix_kana;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\CardPayments\PrefixKanjiDTO $statement_descriptor_prefix_kanji;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'statement_descriptor_prefix' => is_string($value) ? $this->statement_descriptor_prefix = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
