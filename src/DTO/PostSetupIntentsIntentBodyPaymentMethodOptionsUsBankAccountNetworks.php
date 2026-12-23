<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountNetworksRequested;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountNetworks extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountNetworksRequested $requested;
}
