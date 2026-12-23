<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\BalanceSettings\Post\Payments;

final class Post extends DTO
{
    public StringMap $expand;

    public Payments $payments;
}
