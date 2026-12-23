<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\PoliticalExposure;

final class PostAccountsAccountPeopleBody extends DTO
{
    public PostAccountsAccountPeopleBodyAdditionalTosAcceptances $additional_tos_acceptances;

    public PostAccountsAccountPeopleBodyAddress $address;

    public PostAccountsAccountPeopleBodyAddressKana $address_kana;

    public PostAccountsAccountPeopleBodyAddressKanji $address_kanji;

    public string|PostAccountsAccountPeopleBodyDobOption1 $dob;

    public PostAccountsAccountPeopleBodyDocuments $documents;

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

    public PoliticalExposure $political_exposure;

    public PostAccountsAccountPeopleBodyRegisteredAddress $registered_address;

    public PostAccountsAccountPeopleBodyRelationship $relationship;

    public string $ssn_last_4;

    public PostAccountsAccountPeopleBodyUsCfpbData $us_cfpb_data;

    public PostAccountsAccountPeopleBodyVerification $verification;
}
