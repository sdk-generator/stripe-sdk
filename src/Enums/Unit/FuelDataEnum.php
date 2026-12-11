<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Unit;

/**
 * The units for `quantity_decimal`.
 *
 * Used by:
 * - issuing_authorization_fuel_data.Unit
 * - V1.TestHelpers.Issuing.Authorizations.Post.Fuel.Unit
 * - V1.TestHelpers.Issuing.Authorizations.ByAuthorization.Capture.Post.Purchase_details.Fuel.Unit
 * - V1.TestHelpers.Issuing.Authorizations.ByAuthorization.FinalizeAmount.Post.Fuel.Unit
 * - V1.TestHelpers.Issuing.Transactions.CreateForceCapture.Post.Purchase_details.Fuel.Unit
 * - V1.TestHelpers.Issuing.Transactions.CreateUnlinkedRefund.Post.Purchase_details.Fuel.Unit
 */
enum FuelDataEnum: string
{
    case ChargingMinute = 'charging_minute';
    case ImperialGallon = 'imperial_gallon';
    case Kilogram = 'kilogram';
    case KilowattHour = 'kilowatt_hour';
    case Liter = 'liter';
    case Other = 'other';
    case Pound = 'pound';
    case UsGallon = 'us_gallon';
}
