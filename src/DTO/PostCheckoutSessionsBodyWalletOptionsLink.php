<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Display;

final class PostCheckoutSessionsBodyWalletOptionsLink extends DTO
{
    public Display $display;
}
