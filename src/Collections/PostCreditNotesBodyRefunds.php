<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\CreditNotes\Post\Refunds\Item;
use \TypedArray\TypedCollection;

final class PostCreditNotesBodyRefunds extends TypedCollection
{
    protected Item $type;
}
