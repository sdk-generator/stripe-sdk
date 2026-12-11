<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

/**
 * subscription_details_pause_params
 */
final class DetailsPauseDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Pause\BillForDTO $bill_for;
    public \StripeSDK\Enums\InvoicingBehaviorEnum $invoicing_behavior;
    public \StripeSDK\Enums\Object\SubscriptionEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'invoicing_behavior' => is_string($value) ? $this->invoicing_behavior = \StripeSDK\Enums\InvoicingBehaviorEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Object\SubscriptionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
