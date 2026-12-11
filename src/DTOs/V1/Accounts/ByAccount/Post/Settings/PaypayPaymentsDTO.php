<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

/**
 * paypay_payments_settings_specs
 */
final class PaypayPaymentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\StringMaxLength5000Array $additional_files;
    public \StripeSDK\Enums\GoodsTypeEnum $goods_type;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments\PaymentsSiteDTO $site;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additional_files' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->additional_files = $list : parent::assignMember($name, $value),
            'goods_type' => is_string($value) ? $this->goods_type = \StripeSDK\Enums\GoodsTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
