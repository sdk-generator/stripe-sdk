<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AccountBusinessProfileMinorityOwnedBusinessDesignationItem;
use \TypedArray\TypedMap;

final class PostAccountsAccountBodyBusinessProfileMinorityOwnedBusinessDesignation extends TypedMap
{
    protected AccountBusinessProfileMinorityOwnedBusinessDesignationItem $type;
}
