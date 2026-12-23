<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetIdentityVerificationReportsQueryCreatedOption1;
use \StripeSDK\Enums\Type103;

final class GetIdentityVerificationReportsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $client_reference_id;

    public int|GetIdentityVerificationReportsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;

    public Type103 $type;

    #[Length(max: 5000)]
    public string $verification_session;
}
