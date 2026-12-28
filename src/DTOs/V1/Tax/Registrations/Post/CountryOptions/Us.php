<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us\{
    AdmissionsTax, AttendanceTax, EntertainmentTax, GrossReceiptsTax, HospitalityTax, LocalAmusementTax, LocalLeaseTax,
    LuxuryTax, MassTransitParkingTax, ParkingTax, ResortTax, StateSalesTax, TourismTax
};
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsUnitedStatesType;

final class Us extends DTO
{
    public AdmissionsTax $admissions_tax;

    public AttendanceTax $attendance_tax;

    public EntertainmentTax $entertainment_tax;

    public GrossReceiptsTax $gross_receipts_tax;

    public HospitalityTax $hospitality_tax;

    public LocalAmusementTax $local_amusement_tax;

    public LocalLeaseTax $local_lease_tax;

    public LuxuryTax $luxury_tax;

    public MassTransitParkingTax $mass_transit_parking_tax;

    public ParkingTax $parking_tax;

    public ResortTax $resort_tax;

    #[Required, Length(max: 5000)]
    public string $state;

    public StateSalesTax $state_sales_tax;

    public TourismTax $tourism_tax;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsUnitedStatesType $type;
}
