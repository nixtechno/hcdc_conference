<?php

namespace App\Constants;

class VipRole
{
    const ADMIN              = 'Admin';
    const DIRECTOR           = 'Director';
    const HOTEL_OFFICER      = 'Hotel Officer';
    const CONCIERGE          = 'Concierge';
    const CONCIERGE_LEAD     = 'Concierge Lead';
    const PROTOCOL_OFFICER   = 'Protocol Officer';
    const PROTOCOL_LEAD      = 'Protocol Lead';

    // Permissions
    const PERM_MANAGE_HOTEL      = 'manage_hotel';
    const PERM_MANAGE_FLIGHT     = 'manage_flight';
    const PERM_MANAGE_PROTOCOL   = 'manage_protocol';
    const PERM_ASSIGN_CONCIERGE  = 'assign_concierge';
    const PERM_APPROVE_GUEST     = 'approve_guest';
    const PERM_MANAGE_SETTINGS   = 'manage_settings';
    const PERM_UPDATE_STATUS     = 'update_status';

    public static function all(): array
    {
        return [
            self::ADMIN,
            self::DIRECTOR,
            self::HOTEL_OFFICER,
            self::CONCIERGE,
            self::CONCIERGE_LEAD,
            self::PROTOCOL_OFFICER,
            self::PROTOCOL_LEAD,
        ];
    }

    // Roles that can use the concierge mobile app
    public static function appRoles(): array
    {
        return [
            self::CONCIERGE,
            self::CONCIERGE_LEAD,
            self::PROTOCOL_OFFICER,
            self::PROTOCOL_LEAD,
            self::HOTEL_OFFICER,
            self::DIRECTOR,
        ];
    }

    // Permission matrix
    public static function permissionMatrix(): array
    {
        $all = [
            self::PERM_MANAGE_HOTEL,
            self::PERM_MANAGE_FLIGHT,
            self::PERM_MANAGE_PROTOCOL,
            self::PERM_ASSIGN_CONCIERGE,
            self::PERM_APPROVE_GUEST,
            self::PERM_MANAGE_SETTINGS,
            self::PERM_UPDATE_STATUS,
        ];

        return [
            self::ADMIN => $all,
            self::DIRECTOR => $all,
            self::HOTEL_OFFICER => [
                self::PERM_MANAGE_HOTEL,
                self::PERM_UPDATE_STATUS,
            ],
            self::CONCIERGE => [
                self::PERM_MANAGE_HOTEL,
                self::PERM_UPDATE_STATUS,
            ],
            self::CONCIERGE_LEAD => [
                self::PERM_MANAGE_HOTEL,
                self::PERM_ASSIGN_CONCIERGE,
                self::PERM_UPDATE_STATUS,
            ],
            self::PROTOCOL_OFFICER => [
                self::PERM_MANAGE_FLIGHT,
                self::PERM_MANAGE_PROTOCOL,
                self::PERM_UPDATE_STATUS,
            ],
            self::PROTOCOL_LEAD => [
                self::PERM_MANAGE_FLIGHT,
                self::PERM_MANAGE_PROTOCOL,
                self::PERM_UPDATE_STATUS,
            ],
        ];
    }
}
