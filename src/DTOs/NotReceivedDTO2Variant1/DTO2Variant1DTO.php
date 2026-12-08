<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\NotReceivedDTO2Variant1;

/**
 * not_received
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\NotReceivedDTO2Variant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\NotReceivedDTO2Variant1\ExpectedAtDTO $expected_at;
    public \StripeSDK\DTOs\NotReceivedDTO2Variant1\NotReceivedDTO2Variant1ExplanationDTO $explanation;
    public \StripeSDK\DTOs\NotReceivedDTO2Variant1\ProductDescriptionDTO $product_description;
    public \StripeSDK\Enums\NotReceivedDTO2Variant1\ProductTypeEnum $product_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'product_type' => is_string($value) ? $this->product_type = \StripeSDK\Enums\NotReceivedDTO2Variant1\ProductTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
