<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * other
 */
final class OtherDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\EvidenceOtherDTOVariant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\EvidenceOtherDTOVariant1\EvidenceOtherDTOVariant1ExplanationDTO $explanation;
    public \StripeSDK\DTOs\EvidenceOtherDTOVariant1\ProductDescriptionDTO $product_description;
    public \StripeSDK\Enums\EvidenceOtherDTOVariant1\ProductTypeEnum $product_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'product_type' => is_string($value) ? $this->product_type = \StripeSDK\Enums\EvidenceOtherDTOVariant1\ProductTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
