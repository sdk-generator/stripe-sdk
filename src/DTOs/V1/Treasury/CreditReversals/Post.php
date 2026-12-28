<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\CreditReversals;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $received_credit;
}
