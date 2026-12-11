<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Treasury\FinancialAccounts\ByFinancialAccount\Close;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'forwarding_settings' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A different bank account where funds can be deposited/debited in order to get the closing FA's balance to $0
     */
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Close\Post\ForwardingSettingsDTO $forwarding_settings;
}
