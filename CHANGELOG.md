# Changelog

This is the changelog of the `santosdave/amadeus-enterprise` fork. For the history of the upstream library before the fork see [amabnl/amadeus-ws-client](https://github.com/amabnl/amadeus-ws-client/blob/master/CHANGELOG.md).

## [3.2.0] - 2026-10-06

### Added
- `Fare_RepriceOBFees` and `Ticket_UpdateTSTFromOBPricing` SOAP wrappers, contributed by Kiti Chigiri (PR #2).

### Fixed
- `Fare_RepriceOBFees` names the TST in `allFaresInfoGroup` and no longer sends a record locator.
- `Client::VERSION` kept in step with the Composer version.

## [3.1.0] - 2026-09-15

### Changed
- Rebook and reprice request handling updated.

## [3.0.0] - 2026-07-29

### Changed
- NDC order services (`Travel_Order*`) reworked.

## [2.1.1] - 2025-11-07

### Added
- `Ticket_RebookAndRepricePNR` support.

## [2.0.0] and [2.0.1] - 2025-04-23

### Changed
- Request and response structures updated.

## [1.0.1] to [1.0.3] - 2025-03-27 to 2025-04-23

### Added
- `Travel_OrderChange` options and NDC flow updates (`Travel_SeatAvailability`, `Travel_ServiceList`).

## [1.0.0] - 2024-07-10

### Added
- Fork of amabnl/amadeus-ws-client published as `santosdave/amadeus-enterprise`, with the NDC Travel_* message set extended.
