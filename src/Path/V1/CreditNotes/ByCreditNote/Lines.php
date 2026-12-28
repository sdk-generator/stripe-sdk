<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\CreditNotes\ByCreditNote;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Lines extends UriParams
{
    #[Length(max: 5000)]
    public string $credit_note;
}
