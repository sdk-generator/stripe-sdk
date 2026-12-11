<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\ReceivedCredits\Get\Query;

/**
 * linked_flows_param
 */
final class LinkedFlowsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'source_flow_type',
    ];

    public \StripeSDK\Enums\Type\FlowsDetailsEnum $source_flow_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'source_flow_type' => is_string($value) ? $this->source_flow_type = \StripeSDK\Enums\Type\FlowsDetailsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
