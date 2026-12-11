<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Terminal\Readers\ByReader\SetReaderDisplay;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'cart' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'type',
    ];

    /**
     * Cart details to display on the reader screen, including line items, amounts, and currency.
     */
    public \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\SetReaderDisplay\Post\SetReaderDisplayCartDTO $cart;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Type of information to display. Only `cart` is currently supported.
     */
    public \StripeSDK\Enums\Type\DisplayActionEnum $type;
}
