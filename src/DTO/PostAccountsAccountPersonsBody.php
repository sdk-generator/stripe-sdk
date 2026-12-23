<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\PoliticalExposure;

final class PostAccountsAccountPersonsBody extends DTO
{
    public PostAccountsAccountPersonsBodyAdditionalTosAcceptances $additional_tos_acceptances;

    public PostAccountsAccountPersonsBodyAddress $address;

    public PostAccountsAccountPersonsBodyAddressKana $address_kana;

    public PostAccountsAccountPersonsBodyAddressKanji $address_kanji;

    public string|PostAccountsAccountPersonsBodyDobOption1 $dob;

    public PostAccountsAccountPersonsBodyDocuments $documents;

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

    public PostAccountsAccountPersonsBodyRegisteredAddress $registered_address;

    public PostAccountsAccountPersonsBodyRelationship $relationship;

    public string $ssn_last_4;

    public PostAccountsAccountPersonsBodyUsCfpbData $us_cfpb_data;

    public PostAccountsAccountPersonsBodyVerification $verification;
}
