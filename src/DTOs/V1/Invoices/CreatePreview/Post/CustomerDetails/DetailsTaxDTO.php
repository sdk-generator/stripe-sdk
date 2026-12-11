<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails;

/**
 * tax_param
 */
final class DetailsTaxDTO extends \SDKGenerator\Runtime\DTO
{
    public string|\SDKGenerator\Runtime\Clear $ip_address;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ip_address' => $value === '' ? $this->ip_address = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->ip_address = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
