<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Type103;

final class PostIdentityVerificationSessionsBody extends DTO
{
    #[Length(max: 5000)]
    public string $client_reference_id;

    public StringMap $expand;

    public StringMap $metadata;

    public PostIdentityVerificationSessionsBodyOptions $options;

    public PostIdentityVerificationSessionsBodyProvidedDetails $provided_details;

    #[Length(max: 5000)]
    public string $related_customer;

    #[Length(max: 5000)]
    public string $related_customer_account;

    public PostIdentityVerificationSessionsBodyRelatedPerson $related_person;

    public string $return_url;

    public Type103 $type;

    #[Length(max: 5000)]
    public string $verification_flow;
}
