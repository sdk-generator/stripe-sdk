<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodyDocuments extends DTO
{
    public PostAccountsAccountBodyDocumentsBankAccountOwnershipVerification $bank_account_ownership_verification;

    public PostAccountsAccountBodyDocumentsCompanyLicense $company_license;

    public PostAccountsAccountBodyDocumentsCompanyMemorandumOfAssociation $company_memorandum_of_association;

    public PostAccountsAccountBodyDocumentsCompanyMinisterialDecree $company_ministerial_decree;

    public PostAccountsAccountBodyDocumentsCompanyRegistrationVerification $company_registration_verification;

    public PostAccountsAccountBodyDocumentsCompanyTaxIdVerification $company_tax_id_verification;

    public PostAccountsAccountBodyDocumentsProofOfAddress $proof_of_address;

    public PostAccountsAccountBodyDocumentsProofOfRegistration $proof_of_registration;

    public PostAccountsAccountBodyDocumentsProofOfUltimateBeneficialOwnership $proof_of_ultimate_beneficial_ownership;
}
