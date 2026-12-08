<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

/**
 * param
 *
 * If this is a `klarna` PaymentMethod, this hash contains details about the Klarna payment method.
 */
final class PaymentMethodsKlarnaDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\Klarna\KlarnaDobDTO $dob;
}
