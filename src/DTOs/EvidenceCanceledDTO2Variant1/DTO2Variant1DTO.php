<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EvidenceCanceledDTO2Variant1;

/**
 * canceled
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\EvidenceCanceledDTO2Variant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\EvidenceCanceledDTO2Variant1\CanceledAtDTO $canceled_at;
    public \StripeSDK\DTOs\EvidenceCanceledDTO2Variant1\PolicyProvidedDTO $cancellation_policy_provided;
    public \StripeSDK\DTOs\EvidenceCanceledDTO2Variant1\CancellationReasonDTO $cancellation_reason;
    public \StripeSDK\DTOs\EvidenceCanceledDTO2Variant1\ExpectedAtDTO $expected_at;
    public \StripeSDK\DTOs\EvidenceCanceledDTO2Variant1\EvidenceCanceledDTO2Variant1ExplanationDTO $explanation;
    public \StripeSDK\DTOs\EvidenceCanceledDTO2Variant1\ProductDescriptionDTO $product_description;
    public \StripeSDK\Enums\EvidenceCanceledDTO2Variant1\ProductTypeEnum $product_type;
    public \StripeSDK\Enums\EvidenceCanceledDTO2Variant1\ReturnStatusEnum $return_status;
    public \StripeSDK\DTOs\EvidenceCanceledDTO2Variant1\ReturnedAtDTO $returned_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'product_type' => is_string($value) ? $this->product_type = \StripeSDK\Enums\EvidenceCanceledDTO2Variant1\ProductTypeEnum::from($value) : parent::assignMember($name, $value),
            'return_status' => is_string($value) ? $this->return_status = \StripeSDK\Enums\EvidenceCanceledDTO2Variant1\ReturnStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
