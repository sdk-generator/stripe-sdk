<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

/**
 * united_states
 */
final class OptionsUsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'state',
        'type',
    ];

    protected const array VALIDATION = [
        'state' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\AdmissionsTaxDTO $admissions_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\AttendanceTaxDTO $attendance_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\EntertainmentTaxDTO $entertainment_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\ReceiptsTaxDTO $gross_receipts_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\HospitalityTaxDTO $hospitality_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\AmusementTaxDTO $local_amusement_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\LeaseTaxDTO $local_lease_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\LuxuryTaxDTO $luxury_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\ParkingTaxDTO $mass_transit_parking_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\ParkingTax\ParkingTaxDTO $parking_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\ResortTaxDTO $resort_tax;
    public string $state {
        set {
            $this->assigning('state', $value);
            $this->state = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\SalesTaxDTO $state_sales_tax;
    public \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\TourismTaxDTO $tourism_tax;
    public \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Us\UsTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'state' => is_string($value) ? $this->state = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\Us\UsTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
