<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post;

/**
 * documents_specs
 *
 * Documents that may be submitted to satisfy various informational requests.
 */
final class AccountsDocumentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\Post\Documents\OwnershipVerificationDTO $bank_account_ownership_verification;
    public \StripeSDK\DTOs\V1\Accounts\Post\Documents\CompanyLicenseDTO $company_license;
    public \StripeSDK\DTOs\V1\Accounts\Post\Documents\MemorandumAssociationDTO $company_memorandum_of_association;
    public \StripeSDK\DTOs\V1\Accounts\Post\Documents\MinisterialDecreeDTO $company_ministerial_decree;
    public \StripeSDK\DTOs\V1\Accounts\Post\Documents\RegistrationVerificationDTO $company_registration_verification;
    public \StripeSDK\DTOs\V1\Accounts\Post\Documents\IdVerificationDTO $company_tax_id_verification;
    public \StripeSDK\DTOs\V1\Accounts\Post\Documents\ProofAddressDTO $proof_of_address;
    public \StripeSDK\DTOs\V1\Accounts\Post\Documents\BeneficialOwnershipDTO $proof_of_ultimate_beneficial_ownership;
}
