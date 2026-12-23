<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetCreditNotesQueryCreatedOption1;

final class GetCreditNotesQuery extends QueryParams
{
    public int|GetCreditNotesQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $invoice;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;
}
