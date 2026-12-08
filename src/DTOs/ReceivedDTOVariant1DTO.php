<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * not_received
 */
final class ReceivedDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\NotReceivedDTOVariant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\NotReceivedDTOVariant1\ExpectedAtDTO $expected_at;
    public \StripeSDK\DTOs\NotReceivedDTOVariant1\NotReceivedDTOVariant1ExplanationDTO $explanation;
    public \StripeSDK\DTOs\NotReceivedDTOVariant1\ProductDescriptionDTO $product_description;
    public \StripeSDK\Enums\NotReceivedDTOVariant1\ProductTypeEnum $product_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'product_type' => is_string($value) ? $this->product_type = \StripeSDK\Enums\NotReceivedDTOVariant1\ProductTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
