<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Funding;

final class PostTestHelpersConfirmationTokensBodyPaymentMethodDataNaverPay extends DTO
{
    public Funding $funding;
}
