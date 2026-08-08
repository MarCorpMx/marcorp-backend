<?php

namespace App\Support\Notifications;

final class NotificationTypes
{
    public const APPOINTMENT_CREATED = 'appointment_created';

    public const APPOINTMENT_CONFIRMED = 'appointment_confirmed';

    public const APPOINTMENT_CANCELLED = 'appointment_cancelled';

    public const APPOINTMENT_RESCHEDULED = 'appointment_rescheduled';

    public const APPOINTMENT_REMINDER = 'appointment_reminder';
}


final class NotificationChannels
{
    public const EMAIL = 'email';

    public const WHATSAPP = 'whatsapp';

    public const SMS = 'sms';
}


final class NotificationRecipients
{
    public const CLIENT = 'client';

    public const ADMIN = 'admin';
}
