<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * duplicate
 */
final class DuplicateDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'original_transaction' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\EvidenceDuplicateDTOVariant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\EvidenceDuplicateDTOVariant1\CardStatementDTO $card_statement;
    public \StripeSDK\DTOs\EvidenceDuplicateDTOVariant1\CashReceiptDTO $cash_receipt;
    public \StripeSDK\DTOs\EvidenceDuplicateDTOVariant1\CheckImageDTO $check_image;
    public \StripeSDK\DTOs\EvidenceDuplicateDTOVariant1\EvidenceDuplicateDTOVariant1ExplanationDTO $explanation;
    public string $original_transaction {
        set {
            $this->assigning('original_transaction', $value);
            $this->original_transaction = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'original_transaction' => is_string($value) ? $this->original_transaction = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
