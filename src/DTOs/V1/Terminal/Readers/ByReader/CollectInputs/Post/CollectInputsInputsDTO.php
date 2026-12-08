<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post;

/**
 * input_params
 */
final class CollectInputsInputsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'custom_text',
        'type',
    ];

    public \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\InputsItem\CustomTextDTO $custom_text;
    public bool $required;
    public \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs\Post\InputsItem\InputsItemSelectionDTO $selection;
    public \StripeSDK\Collections\V1\Terminal\Readers\ByReader\CollectInputs\Post\InputsItem\InputsItemTogglesCollection $toggles;
    public \StripeSDK\Enums\V1\Terminal\Readers\ByReader\CollectInputs\Post\InputsItem\InputsItemTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'required' => is_bool($value) ? $this->required = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\Terminal\Readers\ByReader\CollectInputs\Post\InputsItem\InputsItemTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
