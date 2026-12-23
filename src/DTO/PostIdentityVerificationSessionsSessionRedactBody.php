<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostIdentityVerificationSessionsSessionRedactBody extends DTO
{
    public StringMap $expand;
}
