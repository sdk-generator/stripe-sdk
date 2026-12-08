<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodOptions;

/**
 * card_param
 */
final class OptionsCardDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodOptions\Card\CardInstallmentsDTO $installments;
}
