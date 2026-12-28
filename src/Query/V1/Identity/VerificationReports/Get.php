<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Identity\VerificationReports;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Identity\VerificationReports\Get\Query\Created\Option1;
use \StripeSDK\Enums\V1\Identity\VerificationSessions\BySession\PostType;

final class Get extends QueryParams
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

    public PostType $type;

    #[Length(max: 5000)]
    public string $verification_session;
}
