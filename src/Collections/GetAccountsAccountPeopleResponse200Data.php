<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Person;
use \TypedArray\TypedCollection;

final class GetAccountsAccountPeopleResponse200Data extends TypedCollection
{
    protected Person $type;
}
