<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Identity\VerificationSession;
use \TypedArray\TypedCollection;

final class GetIdentityVerificationSessionsResponse200Data extends TypedCollection
{
    protected VerificationSession $type;
}
