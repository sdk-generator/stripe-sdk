<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\LinkedAccounts\ByAccount\Refresh\PostFeatures;
use \TypedArray\TypedMap;

final class PostLinkedAccountsAccountRefreshBodyFeatures extends TypedMap
{
    protected PostFeatures $type;
}
