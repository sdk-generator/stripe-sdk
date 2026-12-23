<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\Post\Documents\{
    BankAccountOwnershipVerification, CompanyLicense, CompanyMemorandumOfAssociation, CompanyMinisterialDecree,
    CompanyRegistrationVerification, CompanyTaxIdVerification, ProofOfAddress, ProofOfUltimateBeneficialOwnership
};

final class Documents extends DTO
{
    public BankAccountOwnershipVerification $bank_account_ownership_verification;

    public CompanyLicense $company_license;

    public CompanyMemorandumOfAssociation $company_memorandum_of_association;

    public CompanyMinisterialDecree $company_ministerial_decree;

    public CompanyRegistrationVerification $company_registration_verification;

    public CompanyTaxIdVerification $company_tax_id_verification;

    public ProofOfAddress $proof_of_address;

    public ProofOfUltimateBeneficialOwnership $proof_of_ultimate_beneficial_ownership;
}
