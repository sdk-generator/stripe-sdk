<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of fuel that was purchased.
 *
 * Used by:
 * - issuing_authorization_fuel_data.Type
 * - V1.TestHelpers.Issuing.Authorizations.Post.Fuel.Type
 * - V1.TestHelpers.Issuing.Authorizations.ByAuthorization.Capture.Post.Purchase_details.Fuel.Type
 * - V1.TestHelpers.Issuing.Authorizations.ByAuthorization.FinalizeAmount.Post.Fuel.Type
 * - V1.TestHelpers.Issuing.Transactions.CreateForceCapture.Post.Purchase_details.Fuel.Type
 * - V1.TestHelpers.Issuing.Transactions.CreateUnlinkedRefund.Post.Purchase_details.Fuel.Type
 */
enum FuelDataEnum: string
{
    case Diesel = 'diesel';
    case Other = 'other';
    case UnleadedPlus = 'unleaded_plus';
    case UnleadedRegular = 'unleaded_regular';
    case UnleadedSuper = 'unleaded_super';
}
