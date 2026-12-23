<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountNetworksRequested;

final class Networks extends DTO
{
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountNetworksRequested $requested;
}
