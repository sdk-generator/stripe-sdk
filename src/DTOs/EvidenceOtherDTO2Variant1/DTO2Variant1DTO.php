<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceOtherDTO2Variant1;

/**
 * other
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\EvidenceOtherDTO2Variant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\EvidenceOtherDTO2Variant1\EvidenceOtherDTO2Variant1ExplanationDTO $explanation;
    public \StripeSDK\DTOs\EvidenceOtherDTO2Variant1\ProductDescriptionDTO $product_description;
    public \StripeSDK\Enums\EvidenceOtherDTO2Variant1\ProductTypeEnum $product_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'product_type' => is_string($value) ? $this->product_type = \StripeSDK\Enums\EvidenceOtherDTO2Variant1\ProductTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
