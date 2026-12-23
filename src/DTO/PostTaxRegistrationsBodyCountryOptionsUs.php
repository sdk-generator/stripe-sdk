<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type81;

final class PostTaxRegistrationsBodyCountryOptionsUs extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsUsAdmissionsTax $admissions_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsAttendanceTax $attendance_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsEntertainmentTax $entertainment_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsGrossReceiptsTax $gross_receipts_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsHospitalityTax $hospitality_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsLocalAmusementTax $local_amusement_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsLocalLeaseTax $local_lease_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsLuxuryTax $luxury_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsMassTransitParkingTax $mass_transit_parking_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsParkingTax $parking_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsResortTax $resort_tax;

    #[Required, Length(max: 5000)]
    public string $state;

    public PostTaxRegistrationsBodyCountryOptionsUsStateSalesTax $state_sales_tax;

    public PostTaxRegistrationsBodyCountryOptionsUsTourismTax $tourism_tax;

    #[Required]
    public Type81 $type;
}
