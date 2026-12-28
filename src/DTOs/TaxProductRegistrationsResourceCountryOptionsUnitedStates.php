<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsUnitedStatesType;

final class TaxProductRegistrationsResourceCountryOptionsUnitedStates extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsUsAdmissionsTax $admissions_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsAttendanceTax $attendance_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsEntertainmentTax $entertainment_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsGrossReceiptsTax $gross_receipts_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsHospitalityTax $hospitality_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsLocalAmusementTax $local_amusement_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsLocalLeaseTax $local_lease_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsLuxuryTax $luxury_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsMassTransitParkingTax $mass_transit_parking_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsParkingTax $parking_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsResortTax $resort_tax;

    #[Required, Length(max: 5000)]
    public string $state;

    public TaxProductRegistrationsResourceCountryOptionsUsStateSalesTax $state_sales_tax;

    public TaxProductRegistrationsResourceCountryOptionsUsTourismTax $tourism_tax;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsUnitedStatesType $type;
}
