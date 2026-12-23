<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{GetTopupsQueryAmountOption1, GetTopupsQueryCreatedOption1};
use \StripeSDK\Enums\Status60;

final class GetTopupsQuery extends QueryParams
{
    public int|GetTopupsQueryAmountOption1 $amount;

    public int|GetTopupsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public Status60 $status;
}
