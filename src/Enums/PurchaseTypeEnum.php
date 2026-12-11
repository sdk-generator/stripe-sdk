<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of purchase.
 *
 * Used by:
 * - issuing_authorization_fleet_data.Purchase_type
 * - V1.TestHelpers.Issuing.Authorizations.Post.Fleet.Purchase_type
 * - V1.TestHelpers.Issuing.Authorizations.ByAuthorization.Capture.Post.Purchase_details.Fleet.Purchase_type
 * - V1.TestHelpers.Issuing.Authorizations.ByAuthorization.FinalizeAmount.Post.Fleet.Purchase_type
 * - V1.TestHelpers.Issuing.Transactions.CreateForceCapture.Post.Purchase_details.Fleet.Purchase_type
 * - V1.TestHelpers.Issuing.Transactions.CreateUnlinkedRefund.Post.Purchase_details.Fleet.Purchase_type
 */
enum PurchaseTypeEnum: string
{
    case FuelAndNonFuelPurchase = 'fuel_and_non_fuel_purchase';
    case FuelPurchase = 'fuel_purchase';
    case NonFuelPurchase = 'non_fuel_purchase';
}
