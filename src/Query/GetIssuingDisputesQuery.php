<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetIssuingDisputesQueryCreatedOption1;
use \StripeSDK\Enums\Status25;

final class GetIssuingDisputesQuery extends QueryParams
{
    public int|GetIssuingDisputesQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status25 $status;

    #[Length(max: 5000)]
    public string $transaction;
}
