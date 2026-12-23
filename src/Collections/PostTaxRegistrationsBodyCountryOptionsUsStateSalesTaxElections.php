<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\StateSalesTax\Elections\Item;
use \TypedArray\TypedCollection;

final class PostTaxRegistrationsBodyCountryOptionsUsStateSalesTaxElections extends TypedCollection
{
    protected Item $type;
}
