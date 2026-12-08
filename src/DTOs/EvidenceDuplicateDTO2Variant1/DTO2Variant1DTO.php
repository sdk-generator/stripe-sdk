<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceDuplicateDTO2Variant1;

/**
 * duplicate
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'original_transaction' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\EvidenceDuplicateDTO2Variant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\EvidenceDuplicateDTO2Variant1\CardStatementDTO $card_statement;
    public \StripeSDK\DTOs\EvidenceDuplicateDTO2Variant1\CashReceiptDTO $cash_receipt;
    public \StripeSDK\DTOs\EvidenceDuplicateDTO2Variant1\CheckImageDTO $check_image;
    public \StripeSDK\DTOs\EvidenceDuplicateDTO2Variant1\EvidenceDuplicateDTO2Variant1ExplanationDTO $explanation;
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
