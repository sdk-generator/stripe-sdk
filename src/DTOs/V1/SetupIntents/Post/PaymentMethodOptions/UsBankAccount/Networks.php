<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountNetworksRequested;

final class Networks extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountNetworksRequested $requested;
}
