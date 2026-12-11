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
        'statement_descriptor_prefix_kana' => [
            'maxLength' => 10,
        ],
        'statement_descriptor_prefix_kanji' => [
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
    public string|\SDKGenerator\Runtime\Clear $statement_descriptor_prefix_kana {
        set {
            $this->assigning('statement_descriptor_prefix_kana', $value);
            $this->statement_descriptor_prefix_kana = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $statement_descriptor_prefix_kanji {
        set {
            $this->assigning('statement_descriptor_prefix_kanji', $value);
            $this->statement_descriptor_prefix_kanji = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'statement_descriptor_prefix' => is_string($value) ? $this->statement_descriptor_prefix = $value : parent::assignMember($name, $value),
            'statement_descriptor_prefix_kana' => $value === '' ? $this->statement_descriptor_prefix_kana = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->statement_descriptor_prefix_kana = $value : parent::assignMember($name, $value)),
            'statement_descriptor_prefix_kanji' => $value === '' ? $this->statement_descriptor_prefix_kanji = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->statement_descriptor_prefix_kanji = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
