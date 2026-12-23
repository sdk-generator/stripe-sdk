<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Accounts\Post\BusinessProfileMinorityOwnedBusinessDesignation;
use \TypedArray\TypedMap;

final class PostAccountsBodyBusinessProfileMinorityOwnedBusinessDesignation extends TypedMap
{
    protected BusinessProfileMinorityOwnedBusinessDesignation $type;
}
