<?php

namespace App\Constants;

class VipStatus
{
    const REGISTERED = 'Registered';
    const DIRECTOR_APPROVED = 'Director Approved Guest';
    const PENDING_HOTEL_BOOKING = 'Pending Hotel Booking';
    const HOTEL_RESERVED = 'Hotel Reserved';
    const PENDING_CONCIERGE_INTAKE = 'Pending Concierge Intake';
    const CONCIERGE_PROCESSING = 'Concierge Processing';
    const READY_FOR_PROTOCOL_ASSIGNMENT = 'Ready for Protocol Assignment';
    const PROTOCOL_ASSIGNED = 'Protocol Assigned';
    const IN_TRANSIT = 'In Transit';
    const GUEST_ARRIVED_CITY = 'Guest Arrived City';
    const GUEST_CHECKED_INTO_HOTEL = 'Guest Checked Into Hotel';
    const EVENT_ACTIVE = 'Event Active';
    const DAILY_MOVEMENTS_MANAGED = 'Daily Movements Managed';
    const CHECKOUT_DEPARTURE_SCHEDULED = 'Checkout / Departure Scheduled';
    const GUEST_HANDED_TO_AIRPORT_CONCIERGE = 'Guest Handed to Airport Concierge';
    const GUEST_DEPARTED = 'Guest Departed';
    const COMPLETED = 'Completed';

    public static function all()
    {
        return [
            self::REGISTERED,
            self::DIRECTOR_APPROVED,
            self::PENDING_HOTEL_BOOKING,
            self::HOTEL_RESERVED,
            self::PENDING_CONCIERGE_INTAKE,
            self::CONCIERGE_PROCESSING,
            self::READY_FOR_PROTOCOL_ASSIGNMENT,
            self::PROTOCOL_ASSIGNED,
            self::IN_TRANSIT,
            self::GUEST_ARRIVED_CITY,
            self::GUEST_CHECKED_INTO_HOTEL,
            self::EVENT_ACTIVE,
            self::DAILY_MOVEMENTS_MANAGED,
            self::CHECKOUT_DEPARTURE_SCHEDULED,
            self::GUEST_HANDED_TO_AIRPORT_CONCIERGE,
            self::GUEST_DEPARTED,
            self::COMPLETED,
        ];
    }
}
