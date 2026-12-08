<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodData;

/**
 * param
 */
final class DataKlarnaDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodData\Klarna\KlarnaDobDTO $dob;
}
