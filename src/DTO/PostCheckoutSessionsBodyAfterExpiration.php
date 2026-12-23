<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodyAfterExpiration extends DTO
{
    public PostCheckoutSessionsBodyAfterExpirationRecovery $recovery;
}
