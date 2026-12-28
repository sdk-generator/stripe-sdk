<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{LegalEntityCompanyOwnershipExemptionReason, LegalEntityCompanyStructure};

final class LegalEntityCompany extends DTO
{
    public Address $address;

    public ?LegalEntityJapanAddress $address_kana;

    public ?LegalEntityJapanAddress $address_kanji;

    public Address $administrative_address;

    public bool $directors_provided;

    public ?LegalEntityDirectorshipDeclaration $directorship_declaration;

    public bool $executives_provided;

    #[Length(max: 5000)]
    public string $export_license_id;

    #[Length(max: 5000)]
    public string $export_purpose_code;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Length(max: 5000), NullableField]
    public ?string $name_kana;

    #[Length(max: 5000), NullableField]
    public ?string $name_kanji;

    public bool $owners_provided;

    public ?LegalEntityUboDeclaration $ownership_declaration;

    public LegalEntityCompanyOwnershipExemptionReason $ownership_exemption_reason;

    #[Length(max: 5000), NullableField]
    public ?string $phone;

    public Address $principal_place_of_business;

    public LegalEntityRegistrationDate $registration_date;

    public ?LegalEntityRepresentativeDeclaration $representative_declaration;

    public LegalEntityCompanyStructure $structure;

    public bool $tax_id_provided;

    #[Length(max: 5000)]
    public string $tax_id_registrar;

    public bool $vat_id_provided;

    public ?LegalEntityCompanyVerification $verification;
}
