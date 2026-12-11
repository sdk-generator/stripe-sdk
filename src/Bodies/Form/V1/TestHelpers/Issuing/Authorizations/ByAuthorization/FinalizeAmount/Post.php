<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\FinalizeAmount;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'fleet' => 'nested',
        'fuel' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'final_amount',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The final authorization amount that will be captured by the merchant. This amount is in the authorization currency and in the [smallest currency unit](https://docs.stripe.com/currencies#zero-decimal).
     */
    public int $final_amount;
    /**
     * Fleet-specific information for authorizations using Fleet cards.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\FinalizeAmount\Post\FinalizeAmountFleetDTO $fleet;
    /**
     * Information about fuel that was purchased with this transaction.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\FinalizeAmount\Post\FinalizeAmountFuelDTO $fuel;
}
