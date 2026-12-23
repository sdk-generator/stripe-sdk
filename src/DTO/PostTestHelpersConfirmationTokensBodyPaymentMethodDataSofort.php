<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Country2;

final class PostTestHelpersConfirmationTokensBodyPaymentMethodDataSofort extends DTO
{
    #[Required]
    public Country2 $country;
}
