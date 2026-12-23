<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountNetworksRequested;

final class PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountNetworks extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountNetworksRequested $requested;
}
