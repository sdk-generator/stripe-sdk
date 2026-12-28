<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Accounts\ByAccount\Post\BusinessProfile;

use \StripeSDK\Enums\AccountBusinessProfileMinorityOwnedBusinessDesignation;
use \TypedArray\TypedMap;

final class MinorityOwnedBusinessDesignation extends TypedMap
{
    protected AccountBusinessProfileMinorityOwnedBusinessDesignation $type;
}
