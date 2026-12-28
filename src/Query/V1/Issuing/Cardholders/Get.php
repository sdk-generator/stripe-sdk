<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Issuing\Cardholders;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\Get\Query\Created\Option1;
use \StripeSDK\Enums\{CardholderStatus, CardholderType};

final class Get extends QueryParams
{
    public int|Option1 $created;

    public string $email;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public string $phone_number;

    #[Length(max: 5000)]
    public string $starting_after;

    public CardholderStatus $status;

    public CardholderType $type;
}
