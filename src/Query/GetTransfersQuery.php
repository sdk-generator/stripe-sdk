<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Transfers\Get\Query\Created\Option1;

final class GetTransfersQuery extends QueryParams
{
    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $destination;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public string $transfer_group;
}
