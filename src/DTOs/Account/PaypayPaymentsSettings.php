<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Account;

/**
 * AccountPaypayPaymentsSettings
 */
final class PaypayPaymentsSettings extends \SDKGenerator\Runtime\DTO
{
    /**
     * Additional files that are required to support the onboarding process of your business.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $additional_files;
    /**
     * The type of goods your business sells. Use `digital_content` if you sell digital content. Use `other` for all other types of goods or services.
     */
    public \StripeSDK\Enums\GoodsTypeEnum $goods_type;
    public \StripeSDK\DTOs\Account\PaypaySiteSettings $site;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additional_files' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->additional_files = $list : parent::assignMember($name, $value),
            'goods_type' => is_string($value) ? $this->goods_type = \StripeSDK\Enums\GoodsTypeEnum::from($value) : parent::assignMember($name, $value),
            'site' => $value instanceof \stdClass ? $this->site = new \StripeSDK\DTOs\Account\PaypaySiteSettings($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
