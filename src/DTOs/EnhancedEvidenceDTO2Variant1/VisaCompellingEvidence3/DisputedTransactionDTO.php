<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3;

/**
 * visa_compelling_evidence3_disputed_transaction
 */
final class DisputedTransactionDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransaction\AccountIdDTO $customer_account_id;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransaction\DeviceFingerprintDTO $customer_device_fingerprint;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransaction\DeviceIdDTO $customer_device_id;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransaction\EmailAddressDTO $customer_email_address;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransaction\PurchaseIpDTO $customer_purchase_ip;
    public \StripeSDK\Enums\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransaction\OrServicesEnum $merchandise_or_services;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransaction\ProductDescriptionDTO $product_description;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransaction\ShippingAddressDTO $shipping_address;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'merchandise_or_services' => is_string($value) ? $this->merchandise_or_services = \StripeSDK\Enums\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransaction\OrServicesEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
