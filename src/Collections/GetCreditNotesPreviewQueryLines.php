<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\GetCreditNotesPreviewQueryLinesItem;
use \TypedArray\TypedCollection;

final class GetCreditNotesPreviewQueryLines extends TypedCollection
{
    protected GetCreditNotesPreviewQueryLinesItem $type;
}
