<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetIssuingCardholdersQueryCreatedOption1;
use \StripeSDK\Enums\{AccountHolderType, Status24};

final class GetIssuingCardholdersQuery extends QueryParams
{
    public int|GetIssuingCardholdersQueryCreatedOption1 $created;

    public string $email;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public string $phone_number;

    #[Length(max: 5000)]
    public string $starting_after;

    public Status24 $status;

    public AccountHolderType $type;
}
