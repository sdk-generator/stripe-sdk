<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IdentityVerificationSession;
use \TypedArray\TypedCollection;

final class GetIdentityVerificationSessionsResponse200Data extends TypedCollection
{
    protected IdentityVerificationSession $type;
}
