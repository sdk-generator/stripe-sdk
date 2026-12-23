<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostCreditNotesIdBody extends DTO
{
    public StringMap $expand;

    #[Length(max: 5000)]
    public string $memo;

    public StringMap $metadata;
}
