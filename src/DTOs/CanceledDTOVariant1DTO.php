<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * canceled
 */
final class CanceledDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\EvidenceCanceledDTOVariant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\EvidenceCanceledDTOVariant1\CanceledAtDTO $canceled_at;
    public \StripeSDK\DTOs\EvidenceCanceledDTOVariant1\PolicyProvidedDTO $cancellation_policy_provided;
    public \StripeSDK\DTOs\EvidenceCanceledDTOVariant1\CancellationReasonDTO $cancellation_reason;
    public \StripeSDK\DTOs\EvidenceCanceledDTOVariant1\ExpectedAtDTO $expected_at;
    public \StripeSDK\DTOs\EvidenceCanceledDTOVariant1\EvidenceCanceledDTOVariant1ExplanationDTO $explanation;
    public \StripeSDK\DTOs\EvidenceCanceledDTOVariant1\ProductDescriptionDTO $product_description;
    public \StripeSDK\Enums\EvidenceCanceledDTOVariant1\ProductTypeEnum $product_type;
    public \StripeSDK\Enums\EvidenceCanceledDTOVariant1\ReturnStatusEnum $return_status;
    public \StripeSDK\DTOs\EvidenceCanceledDTOVariant1\ReturnedAtDTO $returned_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'product_type' => is_string($value) ? $this->product_type = \StripeSDK\Enums\EvidenceCanceledDTOVariant1\ProductTypeEnum::from($value) : parent::assignMember($name, $value),
            'return_status' => is_string($value) ? $this->return_status = \StripeSDK\Enums\EvidenceCanceledDTOVariant1\ReturnStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
