<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Accounts\ByAccount\Persons;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPerson extends UriParams
{
    #[Length(max: 5000)]
    public string $account;

    #[Length(max: 5000)]
    public string $person;
}
