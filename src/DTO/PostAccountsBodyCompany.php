<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{OwnershipExemptionReason2, Structure2};

final class PostAccountsBodyCompany extends DTO
{
    public PostAccountsBodyCompanyAddress $address;

    public PostAccountsBodyCompanyAddressKana $address_kana;

    public PostAccountsBodyCompanyAddressKanji $address_kanji;

    public PostAccountsBodyCompanyAdministrativeAddress $administrative_address;

    public bool $directors_provided;

    public PostAccountsBodyCompanyDirectorshipDeclaration $directorship_declaration;

    public bool $executives_provided;

    #[Length(max: 5000)]
    public string $export_license_id;

    #[Length(max: 5000)]
    public string $export_purpose_code;

    #[Length(max: 200)]
    public string $name;

    #[Length(max: 200)]
    public string $name_kana;

    #[Length(max: 200)]
    public string $name_kanji;

    public bool $owners_provided;

    public PostAccountsBodyCompanyOwnershipDeclaration $ownership_declaration;

    public OwnershipExemptionReason2 $ownership_exemption_reason;

    #[Length(max: 5000)]
    public string $phone;

    public PostAccountsBodyCompanyPrincipalPlaceOfBusiness $principal_place_of_business;

    public string|PostAccountsBodyCompanyRegistrationDateOption1 $registration_date;

    #[Length(max: 5000)]
    public string $registration_number;

    public PostAccountsBodyCompanyRepresentativeDeclaration $representative_declaration;

    public Structure2 $structure;

    #[Length(max: 5000)]
    public string $tax_id;

    #[Length(max: 5000)]
    public string $tax_id_registrar;

    #[Length(max: 5000)]
    public string $vat_id;

    public PostAccountsBodyCompanyVerification $verification;
}
