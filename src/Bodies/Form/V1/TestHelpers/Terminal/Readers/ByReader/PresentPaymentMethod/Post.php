<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethod;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'card' => 'nested',
        'card_present' => 'nested',
        'expand' => 'nested',
        'interac_present' => 'nested',
    ];

    /**
     * Simulated on-reader tip amount.
     */
    public int $amount_tip;
    /**
     * Simulated data for the card payment method.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethod\Post\PresentPaymentMethodCardDTO $card;
    /**
     * Simulated data for the card_present payment method.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethod\Post\CardPresentDTO $card_present;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Simulated data for the interac_present payment method.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethod\Post\InteracPresentDTO $interac_present;
    /**
     * Simulated payment type.
     */
    public \StripeSDK\Enums\Type\PaymentMethodEnum $type;
}
