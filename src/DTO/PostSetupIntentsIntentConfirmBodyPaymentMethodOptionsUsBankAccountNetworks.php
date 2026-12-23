<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountNetworksRequested;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountNetworks extends DTO
{
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountNetworksRequested $requested;
}
