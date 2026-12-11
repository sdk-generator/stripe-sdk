<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post;

/**
 * restrictions_params
 *
 * Settings that restrict the redemption of the promotion code.
 */
final class ByPromotionCodeRestrictionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post\Restrictions\CurrencyOptionsMap $currency_options;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currency_options' => $value instanceof \stdClass ? $this->currency_options = new \StripeSDK\DTOs\V1\PromotionCodes\ByPromotionCode\Post\Restrictions\CurrencyOptionsMap($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
