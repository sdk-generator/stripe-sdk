<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetIssuingTransactionsQueryCreatedOption1;
use \StripeSDK\Enums\Type39;

final class GetIssuingTransactionsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $card;

    #[Length(max: 5000)]
    public string $cardholder;

    public int|GetIssuingTransactionsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public Type39 $type;
}
