<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments;

/**
 * paypay_site_specs
 */
final class PaymentsSiteDTO extends \SDKGenerator\Runtime\DTO
{
    public \stdClass $accessible;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments\Site\InDevelopmentDTO $in_development;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments\Site\SiteRestrictedDTO $restricted;
    public \StripeSDK\Enums\Type\SiteSettingsEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\SiteSettingsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
