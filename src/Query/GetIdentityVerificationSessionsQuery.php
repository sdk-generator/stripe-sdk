<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetIdentityVerificationSessionsQueryCreatedOption1;
use \StripeSDK\Enums\Status19;

final class GetIdentityVerificationSessionsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $client_reference_id;

    public int|GetIdentityVerificationSessionsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $related_customer;

    #[Length(max: 5000)]
    public string $related_customer_account;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status19 $status;
}
