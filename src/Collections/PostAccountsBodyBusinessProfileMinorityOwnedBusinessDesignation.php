<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AccountBusinessProfileMinorityOwnedBusinessDesignationItem;
use \TypedArray\TypedMap;

final class PostAccountsBodyBusinessProfileMinorityOwnedBusinessDesignation extends TypedMap
{
    protected AccountBusinessProfileMinorityOwnedBusinessDesignationItem $type;
}
