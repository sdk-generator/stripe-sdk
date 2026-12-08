<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Treasury\FinancialAccounts\ByFinancialAccount;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'features' => 'nested',
        'forwarding_settings' => 'nested',
        'metadata' => 'deepObject',
        'nickname' => 'nested',
        'platform_restrictions' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * Encodes whether a FinancialAccount has access to a particular feature, with a status enum and associated `status_details`. Stripe or the platform may control features via the requested field.
     */
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\ByFinancialAccountFeaturesDTO $features;
    /**
     * A different bank account where funds can be deposited/debited in order to get the closing FA's balance to $0
     */
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\ForwardingSettingsDTO $forwarding_settings;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\ByFinancialAccountMetadataMap $metadata;
    /**
     * The nickname for the FinancialAccount.
     */
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\ByFinancialAccountNicknameDTO $nickname;
    /**
     * The set of functionalities that the platform can restrict on the FinancialAccount.
     */
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\PlatformRestrictionsDTO $platform_restrictions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
