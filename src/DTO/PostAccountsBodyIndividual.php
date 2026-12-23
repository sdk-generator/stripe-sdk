<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\PoliticalExposure;

final class PostAccountsBodyIndividual extends DTO
{
    public PostAccountsBodyIndividualAddress $address;

    public PostAccountsBodyIndividualAddressKana $address_kana;

    public PostAccountsBodyIndividualAddressKanji $address_kanji;

    public string|PostAccountsBodyIndividualDobOption1 $dob;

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

    public PoliticalExposure $political_exposure;

    public PostAccountsBodyIndividualRegisteredAddress $registered_address;

    public PostAccountsBodyIndividualRelationship $relationship;

    #[Length(max: 5000)]
    public string $ssn_last_4;

    public PostAccountsBodyIndividualVerification $verification;
}
