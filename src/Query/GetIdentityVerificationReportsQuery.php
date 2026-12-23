<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Identity\VerificationReports\Get\Query\Created\Option1;
use \StripeSDK\Enums\V1\Identity\VerificationReports\Get\QueryType;

final class GetIdentityVerificationReportsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $client_reference_id;

    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryType $type;

    #[Length(max: 5000)]
    public string $verification_session;
}
