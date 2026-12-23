<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\CreditNotes\Preview\Get\Query\Refunds\Item;
use \TypedArray\TypedCollection;

final class GetCreditNotesPreviewQueryRefunds extends TypedCollection
{
    protected Item $type;
}
