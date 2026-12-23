<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\PoliticalExposure;

final class PostTokensBodyPerson extends DTO
{
    public PostTokensBodyPersonAdditionalTosAcceptances $additional_tos_acceptances;

    public PostTokensBodyPersonAddress $address;

    public PostTokensBodyPersonAddressKana $address_kana;

    public PostTokensBodyPersonAddressKanji $address_kanji;

    public string|PostTokensBodyPersonDobOption1 $dob;

    public PostTokensBodyPersonDocuments $documents;

    public string $email;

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

    public string $phone;

    public PoliticalExposure $political_exposure;

    public PostTokensBodyPersonRegisteredAddress $registered_address;

    public PostTokensBodyPersonRelationship $relationship;

    public string $ssn_last_4;

    public PostTokensBodyPersonUsCfpbData $us_cfpb_data;

    public PostTokensBodyPersonVerification $verification;
}
