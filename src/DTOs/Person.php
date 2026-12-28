<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{StringMap, Strings};
use \StripeSDK\Enums\PersonPoliticalExposure;

final class Person extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account;

    public PersonAdditionalTosAcceptances $additional_tos_acceptances;

    public Address $address;

    public ?LegalEntityJapanAddress $address_kana;

    public ?LegalEntityJapanAddress $address_kanji;

    #[Required]
    public int $created;

    public LegalEntityDob $dob;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Length(max: 5000), NullableField]
    public ?string $first_name;

    #[Length(max: 5000), NullableField]
    public ?string $first_name_kana;

    #[Length(max: 5000), NullableField]
    public ?string $first_name_kanji;

    public Strings $full_name_aliases;

    public ?PersonFutureRequirements $future_requirements;

    public ?string $gender;

    #[Required, Length(max: 5000)]
    public string $id;

    public bool $id_number_provided;

    public bool $id_number_secondary_provided;

    #[Length(max: 5000), NullableField]
    public ?string $last_name;

    #[Length(max: 5000), NullableField]
    public ?string $last_name_kana;

    #[Length(max: 5000), NullableField]
    public ?string $last_name_kanji;

    #[Length(max: 5000), NullableField]
    public ?string $maiden_name;

    public StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $nationality;

    #[Wire('object')]
    public const string OBJECT = 'person';

    #[Length(max: 5000), NullableField]
    public ?string $phone;

    public PersonPoliticalExposure $political_exposure;

    public Address $registered_address;

    public PersonRelationship $relationship;

    public ?PersonRequirements $requirements;

    public bool $ssn_last_4_provided;

    public ?PersonUsCfpbData $us_cfpb_data;

    public LegalEntityPersonVerification $verification;
}
