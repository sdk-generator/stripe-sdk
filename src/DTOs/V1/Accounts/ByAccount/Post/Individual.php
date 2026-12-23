<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Individual\{
    Address, AddressKana, AddressKanji, RegisteredAddress, Relationship, Verification
};
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Individual\Dob\Option1;
use \StripeSDK\Enums\V1\Accounts\ByAccount\Post\IndividualPoliticalExposure;

final class Individual extends DTO
{
    public Address $address;

    public AddressKana $address_kana;

    public AddressKanji $address_kanji;

    public string|Option1 $dob;

    public string $email;

    #[Length(max: 100)]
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

    #[Length(max: 100)]
    public string $last_name;

    #[Length(max: 5000)]
    public string $last_name_kana;

    #[Length(max: 5000)]
    public string $last_name_kanji;

    #[Length(max: 5000)]
    public string $maiden_name;

    public string|stdClass $metadata;

    public string $phone;

    public IndividualPoliticalExposure $political_exposure;

    public RegisteredAddress $registered_address;

    public Relationship $relationship;

    #[Length(max: 5000)]
    public string $ssn_last_4;

    public Verification $verification;
}
