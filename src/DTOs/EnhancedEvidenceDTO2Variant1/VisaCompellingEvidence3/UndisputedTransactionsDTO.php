<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3;

/**
 * visa_compelling_evidence3_prior_undisputed_transaction
 */
final class UndisputedTransactionsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'charge',
    ];

    protected const array VALIDATION = [
        'charge' => [
            'maxLength' => 5000,
        ],
    ];

    public string $charge {
        set {
            $this->assigning('charge', $value);
            $this->charge = $value;
        }
    }
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\PriorUndisputedTransactionsItem\AccountIdDTO $customer_account_id;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\PriorUndisputedTransactionsItem\DeviceFingerprintDTO $customer_device_fingerprint;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\PriorUndisputedTransactionsItem\DeviceIdDTO $customer_device_id;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\PriorUndisputedTransactionsItem\EmailAddressDTO $customer_email_address;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\PriorUndisputedTransactionsItem\PurchaseIpDTO $customer_purchase_ip;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\PriorUndisputedTransactionsItem\ProductDescriptionDTO $product_description;
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\PriorUndisputedTransactionsItem\ShippingAddressDTO $shipping_address;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'charge' => is_string($value) ? $this->charge = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
