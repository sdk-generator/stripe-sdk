<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountNetworksRequested;

final class Networks extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountNetworksRequested $requested;
}
