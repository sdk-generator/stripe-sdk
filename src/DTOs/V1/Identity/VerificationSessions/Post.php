<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\Post\{Options, ProvidedDetails, RelatedPerson};
use \StripeSDK\Enums\V1\Identity\VerificationSessions\BySession\PostType;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $client_reference_id;

    public StringMap $expand;

    public StringMap $metadata;

    public Options $options;

    public ProvidedDetails $provided_details;

    #[Length(max: 5000)]
    public string $related_customer;

    #[Length(max: 5000)]
    public string $related_customer_account;

    public RelatedPerson $related_person;

    public string $return_url;

    public PostType $type;

    #[Length(max: 5000)]
    public string $verification_flow;
}
