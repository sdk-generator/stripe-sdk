<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * merchandise_not_as_described
 */
final class DescribedDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\AsDescribedDTOVariant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\AsDescribedDTOVariant1\AsDescribedDTOVariant1ExplanationDTO $explanation;
    public \StripeSDK\DTOs\AsDescribedDTOVariant1\ReceivedAtDTO $received_at;
    public \StripeSDK\DTOs\AsDescribedDTOVariant1\ReturnDescriptionDTO $return_description;
    public \StripeSDK\Enums\AsDescribedDTOVariant1\ReturnStatusEnum $return_status;
    public \StripeSDK\DTOs\AsDescribedDTOVariant1\ReturnedAtDTO $returned_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'return_status' => is_string($value) ? $this->return_status = \StripeSDK\Enums\AsDescribedDTOVariant1\ReturnStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
