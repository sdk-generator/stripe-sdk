<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AsDescribedDTO3Variant1;

/**
 * merchandise_not_as_described
 */
final class DTO3Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\AsDescribedDTO3Variant1\AdditionalDocumentationDTO $additional_documentation;
    public \StripeSDK\DTOs\AsDescribedDTO3Variant1\AsDescribedDTO3Variant1ExplanationDTO $explanation;
    public \StripeSDK\DTOs\AsDescribedDTO3Variant1\ReceivedAtDTO $received_at;
    public \StripeSDK\DTOs\AsDescribedDTO3Variant1\ReturnDescriptionDTO $return_description;
    public \StripeSDK\Enums\AsDescribedDTO3Variant1\ReturnStatusEnum $return_status;
    public \StripeSDK\DTOs\AsDescribedDTO3Variant1\ReturnedAtDTO $returned_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'return_status' => is_string($value) ? $this->return_status = \StripeSDK\Enums\AsDescribedDTO3Variant1\ReturnStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
