<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Payments;

final class PostAccountsBodyControllerLosses extends DTO
{
    public Payments $payments;
}
