<?php

namespace WellnessLiving\Wl\Appointment\Repeat;

/**
 * The reason why a date of an endless recurring series was not booked by the monthly task.
 *
 * Two
 * of them, {@link RepeatSkipReasonEnum::SERVICE_DELETED} and {@link RepeatSkipReasonEnum::STAFF_REMOVED}, are not the
 * The three reasons of
 * the second group are kept for support only and are never shown: a closed day, a removed client and a date whose time
 * has passed.
 *
 * @method static RepeatSkipReasonEnum idEid(int $id)
 */
class RepeatSkipReasonEnum
{
  /**
   * The asset that the series books is already booked at that time.
   */
  const ASSET_BUSY = 8;

  /**
   * No asset of the type that the service needs is free at that time.
   */
  const ASSET_NONE = 9;

  /**
   * The staff member has another appointment at that time.
   */
  const BUSY = 3;

  /**
   * The client of the series already has an appointment of that session at that time.
   */
  const CLIENT_HOLDS = 11;

  /**
   * For support only: the client of the series was removed from the business.
   */
  const CLIENT_REMOVED = 14;

  /**
   * For support only: the business is closed on that date.
   */
  const CLOSED = 13;

  /**
   * The staff member has reached the daily limit of appointments.
   */
  const DAILY_LIMIT = 5;

  /**
   * The staff member is not set up for the service, or is inactive.
   */
  const NOT_SET_UP = 4;

  /**
   * The staff member has no working hours at that time or location.
   */
  const NO_HOURS = 1;

  /**
   * Any other reason: the technical error is kept for support and is not shown.
   */
  const OTHER = 12;

  /**
   * A series stopped booking: its service was deleted. It is the reason of a series, not of a date.
   */
  const SERVICE_DELETED = 16;

  /**
   * The session is full.
   */
  const SESSION_FULL = 10;

  /**
   * A series stopped booking: its staff member was removed. It is the reason of a series, not of a date.
   */
  const STAFF_REMOVED = 17;

  /**
   * The required staff member can not be assigned.
   */
  const STAFF_REQUIRED = 7;

  /**
   * Not enough staff members are free for a group appointment.
   */
  const STAFF_SHORT = 6;

  /**
   * The staff member has time off or blocked time.
   */
  const TIME_OFF = 2;

  /**
   * For support only: the time of the date has already passed.
   */
  const TIME_PASSED = 15;
}

?>