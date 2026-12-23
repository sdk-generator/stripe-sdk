<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{OwnershipExemptionReason2, Structure2};

final class PostTokensBodyAccountCompany extends DTO
{
    public PostTokensBodyAccountCompanyAddress $address;

    public PostTokensBodyAccountCompanyAddressKana $address_kana;

    public PostTokensBodyAccountCompanyAddressKanji $address_kanji;

    public PostTokensBodyAccountCompanyAdministrativeAddress $administrative_address;

    public bool $directors_provided;

    public PostTokensBodyAccountCompanyDirectorshipDeclaration $directorship_declaration;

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

    public PostTokensBodyAccountCompanyOwnershipDeclaration $ownership_declaration;

    public bool $ownership_declaration_shown_and_signed;

    public OwnershipExemptionReason2 $ownership_exemption_reason;

    #[Length(max: 5000)]
    public string $phone;

    public PostTokensBodyAccountCompanyPrincipalPlaceOfBusiness $principal_place_of_business;

    public string|PostTokensBodyAccountCompanyRegistrationDateOption1 $registration_date;

    #[Length(max: 5000)]
    public string $registration_number;

    public PostTokensBodyAccountCompanyRepresentativeDeclaration $representative_declaration;

    public Structure2 $structure;

    #[Length(max: 5000)]
    public string $tax_id;

    #[Length(max: 5000)]
    public string $tax_id_registrar;

    #[Length(max: 5000)]
    public string $vat_id;

    public PostTokensBodyAccountCompanyVerification $verification;
}
