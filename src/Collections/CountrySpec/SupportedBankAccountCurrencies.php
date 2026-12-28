<?php
declare(strict_types=1);

namespace StripeSDK\Collections\CountrySpec;

use \StripeSDK\Collections\Strings;
use \TypedArray\TypedMap;

final class SupportedBankAccountCurrencies extends TypedMap
{
    protected Strings $type;
}
