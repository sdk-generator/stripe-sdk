<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence;

/**
 * duplicate
 */
final class EvidenceDuplicateDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'explanation' => [
            'maxLength' => 2500,
        ],
        'original_transaction' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $additional_documentation;
    public string|\SDKGenerator\Runtime\Clear $card_statement;
    public string|\SDKGenerator\Runtime\Clear $cash_receipt;
    public string|\SDKGenerator\Runtime\Clear $check_image;
    public string|\SDKGenerator\Runtime\Clear $explanation {
        set {
            $this->assigning('explanation', $value);
            $this->explanation = $value;
        }
    }
    public string $original_transaction {
        set {
            $this->assigning('original_transaction', $value);
            $this->original_transaction = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additional_documentation' => $value === '' ? $this->additional_documentation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->additional_documentation = $value : parent::assignMember($name, $value)),
            'card_statement' => $value === '' ? $this->card_statement = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->card_statement = $value : parent::assignMember($name, $value)),
            'cash_receipt' => $value === '' ? $this->cash_receipt = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->cash_receipt = $value : parent::assignMember($name, $value)),
            'check_image' => $value === '' ? $this->check_image = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->check_image = $value : parent::assignMember($name, $value)),
            'explanation' => $value === '' ? $this->explanation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->explanation = $value : parent::assignMember($name, $value)),
            'original_transaction' => is_string($value) ? $this->original_transaction = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
