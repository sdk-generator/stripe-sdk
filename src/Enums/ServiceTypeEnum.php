<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of fuel service.
 *
 * Used by:
 * - issuing_authorization_fleet_data.Service_type
 * - V1.TestHelpers.Issuing.Authorizations.Post.Fleet.Service_type
 * - V1.TestHelpers.Issuing.Authorizations.ByAuthorization.Capture.Post.Purchase_details.Fleet.Service_type
 * - V1.TestHelpers.Issuing.Authorizations.ByAuthorization.FinalizeAmount.Post.Fleet.Service_type
 * - V1.TestHelpers.Issuing.Transactions.CreateForceCapture.Post.Purchase_details.Fleet.Service_type
 * - V1.TestHelpers.Issuing.Transactions.CreateUnlinkedRefund.Post.Purchase_details.Fleet.Service_type
 */
enum ServiceTypeEnum: string
{
    case FullService = 'full_service';
    case NonFuelTransaction = 'non_fuel_transaction';
    case SelfService = 'self_service';
}
