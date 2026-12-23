<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Identity;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{
    GelatoProvidedDetails, GelatoRelatedPerson, GelatoSessionLastError, GelatoVerificationSessionOptions,
    GelatoVerifiedOutputs, VerificationSessionRedaction
};
use \StripeSDK\Enums\Identity\{VerificationSessionStatus, VerificationSessionType};

final class VerificationSession extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $client_reference_id;

    #[Length(max: 5000), NullableField]
    public ?string $client_secret;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?GelatoSessionLastError $last_error;

    public string|VerificationReport|null $last_verification_report;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'identity.verification_session';

    public ?GelatoVerificationSessionOptions $options;

    public ?GelatoProvidedDetails $provided_details;

    public ?VerificationSessionRedaction $redaction;

    #[Length(max: 5000), NullableField]
    public ?string $related_customer;

    #[Length(max: 5000), NullableField]
    public ?string $related_customer_account;

    public GelatoRelatedPerson $related_person;

    #[Required]
    public VerificationSessionStatus $status;

    #[Required]
    public VerificationSessionType $type;

    #[Length(max: 5000), NullableField]
    public ?string $url;

    #[Length(max: 5000)]
    public string $verification_flow;

    public ?GelatoVerifiedOutputs $verified_outputs;
}
