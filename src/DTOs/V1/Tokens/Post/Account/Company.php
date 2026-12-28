<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Account;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tokens\Post\Account\Company\{
    Address, AddressKana, AddressKanji, AdministrativeAddress, DirectorshipDeclaration, OwnershipDeclaration,
    PrincipalPlaceOfBusiness, RepresentativeDeclaration, Verification
};
use \StripeSDK\DTOs\V1\Tokens\Post\Account\Company\RegistrationDate\Option1;
use \StripeSDK\Enums\V1\Accounts\ByAccount\Post\{CompanyOwnershipExemptionReason, CompanyStructure};

final class Company extends DTO
{
    public Address $address;

    public AddressKana $address_kana;

    public AddressKanji $address_kanji;

    public AdministrativeAddress $administrative_address;

    public bool $directors_provided;

    public DirectorshipDeclaration $directorship_declaration;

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

    public OwnershipDeclaration $ownership_declaration;

    public bool $ownership_declaration_shown_and_signed;

    public CompanyOwnershipExemptionReason $ownership_exemption_reason;

    #[Length(max: 5000)]
    public string $phone;

    public PrincipalPlaceOfBusiness $principal_place_of_business;

    public string|Option1 $registration_date;

    #[Length(max: 5000)]
    public string $registration_number;

    public RepresentativeDeclaration $representative_declaration;

    public CompanyStructure $structure;

    #[Length(max: 5000)]
    public string $tax_id;

    #[Length(max: 5000)]
    public string $tax_id_registrar;

    #[Length(max: 5000)]
    public string $vat_id;

    public Verification $verification;
}
