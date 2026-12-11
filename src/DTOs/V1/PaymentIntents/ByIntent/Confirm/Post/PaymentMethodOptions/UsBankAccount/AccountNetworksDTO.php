<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount;

/**
 * networks_options_param
 */
final class AccountNetworksDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\Network\PaymentsPaymentMethodDetailsUsBankAccountEnumArray $requested;
}
