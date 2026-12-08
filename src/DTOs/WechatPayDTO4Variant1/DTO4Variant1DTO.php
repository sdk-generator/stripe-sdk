<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\WechatPayDTO4Variant1;

/**
 * payment_method_options_param
 */
final class DTO4Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'app_id' => [
            'maxLength' => 5000,
        ],
    ];

    public string $app_id {
        set {
            $this->assigning('app_id', $value);
            $this->app_id = $value;
        }
    }
    public \StripeSDK\Enums\WechatPayDTO4Variant1\WechatPayDTO4Variant1ClientEnum $client;
    public \StripeSDK\Enums\WechatPayDTO4Variant1\FutureUsageEnum $setup_future_usage;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'app_id' => is_string($value) ? $this->app_id = $value : parent::assignMember($name, $value),
            'client' => is_string($value) ? $this->client = \StripeSDK\Enums\WechatPayDTO4Variant1\WechatPayDTO4Variant1ClientEnum::from($value) : parent::assignMember($name, $value),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\WechatPayDTO4Variant1\FutureUsageEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
