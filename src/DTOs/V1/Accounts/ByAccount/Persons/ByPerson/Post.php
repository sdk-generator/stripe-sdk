<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\{
    AdditionalTosAcceptances, Address, AddressKana, AddressKanji, Documents, RegisteredAddress, Relationship,
    UsCfpbData, Verification
};
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Dob\Option1;
use \StripeSDK\Enums\V1\Accounts\ByAccount\Persons\ByPerson\PostPoliticalExposure;

final class Post extends DTO
{
    public AdditionalTosAcceptances $additional_tos_acceptances;

    public Address $address;

    public AddressKana $address_kana;

    public AddressKanji $address_kanji;

    public string|Option1 $dob;

    public Documents $documents;

    public string $email;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $first_name;

    #[Length(max: 5000)]
    public string $first_name_kana;

    #[Length(max: 5000)]
    public string $first_name_kanji;

    public StringMap|string $full_name_aliases;

    public string $gender;

    #[Length(max: 5000)]
    public string $id_number;

    #[Length(max: 5000)]
    public string $id_number_secondary;

    #[Length(max: 5000)]
    public string $last_name;

    #[Length(max: 5000)]
    public string $last_name_kana;

    #[Length(max: 5000)]
    public string $last_name_kanji;

    #[Length(max: 5000)]
    public string $maiden_name;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $nationality;

    #[Length(max: 5000)]
    public string $person_token;

    public string $phone;

    public PostPoliticalExposure $political_exposure;

    public RegisteredAddress $registered_address;

    public Relationship $relationship;

    public string $ssn_last_4;

    public UsCfpbData $us_cfpb_data;

    public Verification $verification;
}
