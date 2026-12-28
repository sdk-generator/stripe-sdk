<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Files;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Files\Get\Query\Created\Option1;
use \StripeSDK\Enums\FilePurpose;

final class Get extends QueryParams
{
    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public FilePurpose $purpose;

    #[Length(max: 5000)]
    public string $starting_after;
}
