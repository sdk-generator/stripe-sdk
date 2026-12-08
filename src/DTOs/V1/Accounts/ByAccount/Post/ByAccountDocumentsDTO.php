<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post;

/**
 * documents_specs_update
 *
 * Documents that may be submitted to satisfy various informational requests.
 */
final class ByAccountDocumentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\OwnershipVerificationDTO $bank_account_ownership_verification;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\CompanyLicenseDTO $company_license;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\MemorandumAssociationDTO $company_memorandum_of_association;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\MinisterialDecreeDTO $company_ministerial_decree;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\RegistrationVerificationDTO $company_registration_verification;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\IdVerificationDTO $company_tax_id_verification;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\ProofAddressDTO $proof_of_address;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\ProofRegistrationDTO $proof_of_registration;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\BeneficialOwnershipDTO $proof_of_ultimate_beneficial_ownership;
}
