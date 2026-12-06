<?php
declare(strict_types=1);

/*
 * ride_rules.php - the trip state rules in one place (docs/design/state-trip.md).
 * Maps the Ride class in class-diagram.md (canCancel, advanceTo) to code.
 *
 *   REQUESTED -> MATCHED -> DRIVER_ARRIVED -> IN_PROGRESS -> COMPLETED
 *   REQUESTED or MATCHED -> CANCELLED (passenger cancels)
 */

const RIDE_ACTIVE_STATUSES = ['REQUESTED', 'MATCHED', 'DRIVER_ARRIVED', 'IN_PROGRESS'];

/* The only moves a driver may make (FR-PAS-06, US-11). */
const RIDE_DRIVER_MOVES = [
    'MATCHED'        => 'DRIVER_ARRIVED',
    'DRIVER_ARRIVED' => 'IN_PROGRESS',
    'IN_PROGRESS'    => 'COMPLETED',
];

/* FR-PAS-07: a ride can be cancelled only before the driver arrives. */
function ride_can_cancel(string $status): bool
{
    return in_array($status, ['REQUESTED', 'MATCHED'], true);
}

/* True when a driver may move a ride from $from to $to. */
function ride_can_advance(string $from, string $to): bool
{
    return isset(RIDE_DRIVER_MOVES[$from]) && RIDE_DRIVER_MOVES[$from] === $to;
}

/* "'REQUESTED', 'MATCHED', ..." for use inside an SQL IN (...) list. */
function ride_active_sql(): string
{
    return "'" . implode("', '", RIDE_ACTIVE_STATUSES) . "'";
}
