<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodyDocuments extends DTO
{
    public PostAccountsBodyDocumentsBankAccountOwnershipVerification $bank_account_ownership_verification;

    public PostAccountsBodyDocumentsCompanyLicense $company_license;

    public PostAccountsBodyDocumentsCompanyMemorandumOfAssociation $company_memorandum_of_association;

    public PostAccountsBodyDocumentsCompanyMinisterialDecree $company_ministerial_decree;

    public PostAccountsBodyDocumentsCompanyRegistrationVerification $company_registration_verification;

    public PostAccountsBodyDocumentsCompanyTaxIdVerification $company_tax_id_verification;

    public PostAccountsBodyDocumentsProofOfAddress $proof_of_address;

    public PostAccountsBodyDocumentsProofOfUltimateBeneficialOwnership $proof_of_ultimate_beneficial_ownership;
}
