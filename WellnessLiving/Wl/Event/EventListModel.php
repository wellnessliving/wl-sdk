<?php

namespace WellnessLiving\Wl\Event;

use WellnessLiving\Core\Drive\DriveTypeSid;
use WellnessLiving\Core\Sid\YesNoSid;
use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\Core\a\AFlagSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Resource\ResourceCategoryEnum;
use WellnessLiving\Wl\Visit\WlVisitSid;
use WellnessLiving\Wl\WlScheduleTimeSid;

/**
 * Retrieves a list of events that fit the given filter parameters.
 *
 * @method WlModelRequest get() Returns the list of events matching the specified filter parameters.  Used to display the event schedule on business and location pages. Supports filtering by location, date range, staff, and booking status. Results are cached per business and user context; the cache is invalidated automatically when events are modified.
 * @method WlModelRequest put() Resets the event list cache for the specified business and user.  Call this after modifying event data to force the next request to rebuild the schedule from the database. Can also conditionally reset without parameters if the caller determines a reset is needed.
 */
class EventListModel extends WlModelAbstract
{
  /**
   * List of class keys applied by filter.
   *
   * @get get
   * @var string[]|null
   */
  public $a_class_filter = null;

  /**
   * List of day the week applied by filter {@link ADateWeekSid}.
   *
   * @get get
   * @var int[]|null
   */
  public $a_day = null;

  /**
   * List of enrollment blocks keys applied by filter.
   *
   * @get get
   * @var string[]|null
   */
  public $a_enrollment_block_filter = null;

  /**
   * List of available enrollment blocks matching the requested parameters.
   *
   * Key is the enrollment block key. 
   * Value is the title of the first event found in that enrollment block.
   *
   * @get result
   * @var string[]
   */
  public $a_enrollment_block_list = [];

  /**
   * A list of events corresponding to requested parameters.
   *
   * <dl>
   *   <dt>array `a_age_restriction`</dt>
   *   <dd>
   *     Information about age restrictions for this event, has the following structure:
   *     <dl>
   *       <dt>int|null `i_age_from`</dt>
   *       <dd>
   *         The minimum age for participation in the event.
   *  `null` if there's no minimum age set or information isn't available.
   *       </dd>
   * 
   *       <dt>int|null `i_age_to`</dt>
   *       <dd>
   *         The age limit for participation in the event.
   * `null` if there's no age limit set or information isn't available.
   *       </dd>
   * 
   *       <dt>bool `is_age_public`</dt>
   *       <dd>
   *         `true` if age restrictions are public and available, `false` if they're hidden.
   * When restrictions are hidden and the current user isn't a staff member, the age range will be empty.
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_class_tab`</dt>
   *   <dd>List of book now tags connected to this event.</dd>
   * 
   *   <dt>array `a_logo`</dt>
   *   <dd>
   *     Data about logo of the event.
   *     <dl>
   *       <dt>int `i_height`</dt>
   *       <dd>Thumbnail height in pixels.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>Thumbnail width in pixels.</dd>
   * 
   *       <dt>bool `is_old`</dt>
   *       <dd>`false` for the new wide-rectangle format; `true` for the legacy square format.</dd>
   * 
   *       <dt>string `s_url`</dt>
   *       <dd>Thumbnail URL.</dd>
   *     </dl>
   *     <dl>
   *       <dt>int `i_height_src`</dt>
   *       <dd>Original image height in pixels.</dd>
   * 
   *       <dt>int `i_rotate`</dt>
   *       <dd>Rotation angle applied relative to the original.</dd>
   * 
   *       <dt>int `i_width_src`</dt>
   *       <dd>Original image width in pixels.</dd>
   * 
   *       <dt>int `id_type_src`</dt>
   *       <dd>Image type identifier.
   * One of {@link DriveTypeSid} constants.</dd>
   * 
   *       <dt>bool `is-resize`</dt>
   *       <dd>`true` if the image was resized; `false` if `url-thumbnail` equals `url-view`.</dd>
   * 
   *       <dt>string `url-thumbnail`</dt>
   *       <dd>URL of the resized thumbnail image.</dd>
   * 
   *       <dt>string `url-view`</dt>
   *       <dd>URL of the original image in file storage.</dd>
   *     </dl>
   *     <dl>
   *       <dt>bool `is_empty`</dt>
   *       <dd>`true` if a placeholder is shown instead of an actual logo.</dd>
   * 
   *       <dt>bool|null `is_own`</dt>
   *       <dd>
   *         `true` if the logo belongs to this class, `false` if inherited from the location,
   * `null` if the image is empty.
   *       </dd>
   * 
   *       <dt>string `k_business`</dt>
   *       <dd>Business key.</dd>
   * 
   *       <dt>string `k_class`</dt>
   *       <dd>Class key.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_schedule`</dt>
   *   <dd>
   *     List of scheduled sessions of the event.
   *     <dl>
   *       <dt>int[] `a_day`</dt>
   *       <dd>List of weekday numbers when event occur.</dd>
   * 
   *       <dt>array `a_repeat`</dt>
   *       <dd>
   *         Information about event repeating.
   *         <dl>
   *           <dt>int `i_repeat`</dt>
   *           <dd>Count of the periods which are specified in `id_repeat`.</dd>
   * 
   *           <dt>int `id_repeat`</dt>
   *           <dd>Measuring unit of `i_repeat` (week, month, year) from {@link ADurationSid}.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>array[] `a_staff_member`</dt>
   *       <dd>
   *         List of staff members providing event session.
   *         <dl>
   *           <dt>string `k_staff_member`</dt>
   *           <dd>Staff member key.</dd>
   * 
   *           <dt>string `text_business_role`</dt>
   *           <dd>Staff member role title.</dd>
   * 
   *           <dt>string `text_mail`</dt>
   *           <dd>Staff member email address.</dd>
   * 
   *           <dt>string `text_name_first`</dt>
   *           <dd>Staff member first name.</dd>
   * 
   *           <dt>string `text_name_full`</dt>
   *           <dd>Staff member full name.</dd>
   * 
   *           <dt>string `text_name_last`</dt>
   *           <dd>Staff member last name.</dd>
   * 
   *           <dt>string `uid`</dt>
   *           <dd>Staff member uid.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>string[] `a_virtual_location`</dt>
   *       <dd>
   *         List of location keys where the virtual service can be booked from other locations.
   * 
   * Empty array if the setting is off or no locations are selected.
   *       </dd>
   * 
   *       <dt>string `dl_end`</dt>
   *       <dd>End date of the schedule in `MySql` format.</dd>
   * 
   *       <dt>string `dl_start`</dt>
   *       <dd>Start date of the schedule in `MySql` format.</dd>
   * 
   *       <dt>bool `is_day`</dt>
   *       <dd>Whether this is a single day schedule (start and end dates of the schedule are the same).</dd>
   * 
   *       <dt>string `k_class_period`</dt>
   *       <dd>Class period key.</dd>
   * 
   *       <dt>string `k_location`</dt>
   *       <dd>Location key.</dd>
   * 
   *       <dt>string `k_resource_location`</dt>
   *       <dd>
   *         Resource key, which has category {@link ResourceCategoryEnum::LOCATION}.
   * Only one such resource can be selected for a schedule.
   * 
   * Empty string, if no off-site location is used.
   * `null` if field is not loaded.
   *       </dd>
   * 
   *       <dt>string `s_time_end`</dt>
   *       <dd>
   *         End time of the scheduled sessions in `MySql` time format (`HH:MM:SS`).
   * 
   * It is in the same time zone as {@link \Wl\Event\EventListItemScheduleEntity::$text_time}: the time zone of the location,
   * or the time zone of the profile of the client when the business lets clients choose a time zone in the profile
   * and {@link EventListModel::$uid} is passed.
   * 
   * It is the start time plus the duration of the session, so it is earlier than
   *
   * 
   * 
   *       </dd>
   * 
   *       <dt>string `s_time_start`</dt>
   *       <dd>
   *         Start time of the scheduled sessions in `MySql` time format (`HH:MM:SS`).
   * 
   * It is in the same time zone as {@link \Wl\Event\EventListItemScheduleEntity::$text_time}: the time zone of the location,
   * or the time zone of the profile of the client when the business lets clients choose a time zone in the profile
   * and {@link EventListModel::$uid} is passed.
   * 
   * 
   *       </dd>
   * 
   *       <dt>string `s_timezone_location`</dt>
   *       <dd>
   *         Identifier of the timezone of the location of the session (for example `America/New_York`).
   * 
   * It never depends on the timezone of the client. Use it to find out whether the early bird price is still
   *
   *       </dd>
   * 
   *       <dt>string `text_location`</dt>
   *       <dd>Location title.</dd>
   * 
   *       <dt>string `text_room`</dt>
   *       <dd>Room where the session takes place.</dd>
   * 
   *       <dt>string `text_time`</dt>
   *       <dd>Start and end time of the scheduled sessions in human readable format.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_search_tag`</dt>
   *   <dd>
   *     List of search tags connected to this event.
   *     <dl>
   *       <dt>string `k_search_tag`</dt>
   *       <dd>Search tag key. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>Name of the tag.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_session_user`</dt>
   *   <dd>
   *     Future sessions of this event that {@link EventListModel::$uid} holds, booked or on the wait list, ordered by
   *  date.
   * 
   * Only the own visits of the user (the user is the attendee) are listed, never the visits of the related
   *  profiles of the user. Empty when {@link EventListModel::$uid} is not passed.
   * 
   * Sessions that can no longer be booked (the event is closed, the limit of the wait list is reached) are listed
   *  too.
   * 
   * Every session is a separate entry, also when {@link \Wl\Event\EventListItemEntity::$a_schedule} merges several
   *  schedules into one item.
   *
   * This list may hold more entries than {@link \Wl\Event\EventListItemEntity::$i_session_future}: that count is capped at
   *  250 sessions, and it skips the dates that a schedule no longer produces (for example a holiday added after
   *  the booking). So compare the count of this list with {@link \Wl\Event\EventListItemEntity::$i_session_future} by `>=`,
   *  not by `==`.
   *     <dl>
   *       <dt>string `dtu_date`</dt>
   *       <dd>
   *         Date and time of the session in UTC, in `MySQL` format (for example `2026-11-05 13:00:00`).
   * 
   * 
   *       </dd>
   * 
   *       <dt>bool `is_user_wait`</dt>
   *       <dd>
   *         `true` if the user is on the wait list of the session ({@link WlVisitSid::WAIT}).
   * `false` if the user holds an active visit of the session ({@link WlVisitSid::ATTEND}, {@link WlVisitSid::BOOK} or
   *  {@link WlVisitSid::PENDING}).
   *       </dd>
   * 
   *       <dt>string `k_class_period`</dt>
   *       <dd>Key of the class period of the session.
   * </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array|null `a_ticket_inventory`</dt>
   *   <dd>
   *     Returns how many tickets can be sold for the ticketed event the class belongs to, and how
   *  many of those are still available to sell. 
   * 
   *  `null` if the class is not a ticketed event.
   *     <dl>
   *       <dt>int `i_capacity`</dt>
   *       <dd>Total number of tickets that can be sold for the event.</dd>
   * 
   *       <dt>int `i_remain`</dt>
   *       <dd>Number of tickets still available to sell.</dd>
   * 
   *       <dt>int `i_order_limit`</dt>
   *       <dd>Maximum number of tickets that can be ordered for the event in one purchase. `0` if there is no limit.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_tickets`</dt>
   *   <dd>
   *     List of ticket options available for booking the event. Empty if the event is not a ticketed
   * event.
   *     <dl>
   *       <dt>string `k_ticket_option`</dt>
   *       <dd>
   *         Globally unique identifier of the ticket option. 
   *       </dd>
   * 
   *       <dt>string `m_price`</dt>
   *       <dd>One ticket price.</dd>
   * 
   *       <dt>string|null `m_price_early`</dt>
   *       <dd>
   *         One ticket price with the early bird applied, taken from the settings of the event. `null` if the event
   * has no early bird. The end of the early bird period is not taken into account, so the client decides
   * whether to apply this price.
   *       </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>Ticket option name.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>bool `can_book`</dt>
   *   <dd>
   *     Whether event can be booked or not.
   * * `true` - there are no restrictions to book this event in general.
   * * `false` - for some reason event cannot be booked.
   * 
   * The reason can be found in the following fields:
   * * {@link \Wl\Event\EventListItemEntity::$html_reason}
   * * {@link \Wl\Event\EventListItemEntity::$id_reason}
   * * {@link \Wl\Event\EventListItemEntity::$sid_reason}
   * 
   * This field can be used instead of {@link \Wl\Event\EventListItemEntity::$is_bookable}
   *  and covers a significant number of checks under its value.
   *   </dd>
   * 
   *   <dt>bool `can_cancel`</dt>
   *   <dd>Whether current user can cancel already booked event.</dd>
   * 
   *   <dt>string|null `dl_early`</dt>
   *   <dd>
   *     The last date when the early bird price is applied, in `MySql` date format. `null` if the event has
   * no early bird.
   * 
   * The early bird price applies while the current date in the timezone of the location of the session
   * ({@link \Wl\Event\EventListItemScheduleEntity::$s_timezone_location}) is not later than this date, the date itself
   * included. This is the same rule that is used when the event is purchased.
   * Applies to {@link \Wl\Event\EventListItemEntity::$m_price_total_early} and to `m_price_early` of
   *
   *   </dd>
   * 
   *   <dt>string `dl_end`</dt>
   *   <dd>End date of the scheduled session in `MySql` format.</dd>
   * 
   *   <dt>string `dl_session`</dt>
   *   <dd>Local date of the closest session of the event.</dd>
   * 
   *   <dt>string `dl_start`</dt>
   *   <dd>Start date of the scheduled sessions in `MySql` format.</dd>
   * 
   *   <dt>string `dtu_session`</dt>
   *   <dd>Date of the closest session of the event.</dd>
   * 
   *   <dt>string `html_reason`</dt>
   *   <dd>
   *     Reason why session can not be booked.
   *
   *   </dd>
   * 
   *   <dt>int `i_book_active`</dt>
   *   <dd>
   *     Number of clients in the active list.
   * 
   * For non-block events, this is the sum across all future sessions of the event (same aggregation as used
   * For block events, this is the count for the whole block.
   *   </dd>
   * 
   *   <dt>int `i_capacity`</dt>
   *   <dd>
   *     Capacity of the active list.
   * 
   * For non-block events, this is {@link \Wl\Event\EventListItemEntity::$i_session_future} multiplied by the capacity of
   * For block events,
   *  this is the capacity of the whole block.
   *   </dd>
   * 
   *   <dt>int `i_session_all`</dt>
   *   <dd>Number of all sessions in the event.</dd>
   * 
   *   <dt>int `i_session_future`</dt>
   *   <dd>Number of future sessions in the event.</dd>
   * 
   *   <dt>int `i_session_past`</dt>
   *   <dd>Number of past sessions in the event.</dd>
   * 
   *   <dt>int `i_wait`</dt>
   *   <dd>
   *     Number of clients in the wait list.
   * 
   * For non-block events, this is the sum across all future sessions of the event. For block events, this is
   *  the count for the whole block.
   *   </dd>
   * 
   *   <dt>int|null `i_wait_limit`</dt>
   *   <dd>
   *     Wait list limit of the event.
   * 
   * `null` if wait list is not enabled for this event, or if it is enabled without a limit.
   *   </dd>
   * 
   *   <dt>int `id_reason`</dt>
   *   <dd>ID of deny reason.</dd>
   * 
   *   <dt>bool `is_age_restrict`</dt>
   *   <dd>Whether booking of this event restricted because of age rules for {@link EventListModel}.</dd>
   * 
   *   <dt>bool `is_age_restrict_only`</dt>
   *   <dd>`true` if this event booking is restricted and restricted because of client's age only.
   * `false` otherwise.</dd>
   * 
   *   <dt>bool|null `is_available`</dt>
   *   <dd>
   *     Whether the event is available for booking or not.
   * The flag refers to the Available/Unavailable filter.
   * 
   * `null` if the field is not initialized.
   *   </dd>
   * 
   *   <dt>bool `is_block`</dt>
   *   <dd>
   *     Whether single sessions of the event can be booked.
   * 
   * Depending on current backend/fronted status.
   * 
   * 
   * `true` - booking single sessions are not allowed.
   * `false` - booking single sessions are allowed.
   *   </dd>
   * 
   *   <dt>bool `is_book_for_guest`</dt>
   *   <dd>
   *     Allow clients to book on behalf of a guest.
   * 
   * `true` if clients can book on behalf of a guest.
   * `false` otherwise.
   *   </dd>
   * 
   *   <dt>bool `is_bookable`</dt>
   *   <dd>
   *     Whether event is bookable.
   * 
   * * `true` - there are no restrictions to book this event in general.
   * * `false` - for some reason event cannot be booked.
   * 
   * <b>Attention!!!</b>
   * 
   * Historically, the value of this field may not cover all expected checks,
   *  and may be confusing to someone.
   * 
   * It is properly used in combination with a number of other flags.
   * 
   * If you need a flag that covers most of the checks please
   *
   *   </dd>
   * 
   *   <dt>bool `is_booked`</dt>
   *   <dd>Whether event is already booked.</dd>
   * 
   *   <dt>bool `is_cancellation_enabled`</dt>
   *   <dd>`true` if clients can cancel this event. Otherwise, this will be `false`.</dd>
   * 
   *   <dt>bool `is_closed`</dt>
   *   <dd>
   *     Whether booking of the event is closed already.
   * Means that in general it is bookable but currently booking is closed.
   *   </dd>
   * 
   *   <dt>bool `is_full`</dt>
   *   <dd>Whether event is full already.</dd>
   * 
   *   <dt>bool `is_online`</dt>
   *   <dd>`true` if this class can be booked by any client; `false` otherwise.</dd>
   * 
   *   <dt>bool `is_online_private`</dt>
   *   <dd>
   *     `true` means to show class only for clients who can book online,
   * `false` means to show class for all clients.
   *   </dd>
   * 
   *   <dt>bool `is_open`</dt>
   *   <dd>Whether event sessions can be booked after event has started.</dd>
   * 
   *   <dt>bool `is_promotion_only`</dt>
   *   <dd>
   *     Whether clients of the business can pay for the event with purchase option only.
   * 
   * `true` if event can be paid with purchase option only.
   * `false` if full event purchase or single session purchase are allowed.
   *   </dd>
   * 
   *   <dt>bool `is_prorate`</dt>
   *   <dd>Whether event sessions can be booked partially.</dd>
   * 
   *   <dt>bool `is_single_buy`</dt>
   *   <dd>Whether class/event can be paid with single session.</dd>
   * 
   *   <dt>bool `is_ticket`</dt>
   *   <dd>`true` if the event is a ticketed event, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_user_booked`</dt>
   *   <dd>
   *     Whether current user is booked or on the wait list.
   * 
   * Unlike {@link \Wl\Event\EventListItemEntity::$is_booked}, this field is also `true` when the user is on the wait
   *  list, not only when actually booked into the active list.
   *   </dd>
   * 
   *   <dt>bool `is_virtual`</dt>
   *   <dd>Whether event is virtual.</dd>
   * 
   *   <dt>bool `is_wait_list_enabled`</dt>
   *   <dd>Whether wait list is enabled for this event.</dd>
   * 
   *   <dt>string `k_class`</dt>
   *   <dd>Class key.</dd>
   * 
   *   <dt>string `k_class_period`</dt>
   *   <dd>Class period key of the closest session of the event.</dd>
   * 
   *   <dt>string `k_enrollment_block`</dt>
   *   <dd>Key of enrollment block that corresponds to current row.</dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>Location key of the closest session of the event.</dd>
   * 
   *   <dt>string `m_price_max`</dt>
   *   <dd>Maximum price per session in the event.</dd>
   * 
   *   <dt>string `m_price_min`</dt>
   *   <dd>Minimum price per session in the event.</dd>
   * 
   *   <dt>string `m_price_total`</dt>
   *   <dd>Price of the entire event.</dd>
   * 
   *   <dt>string `m_price_total_early`</dt>
   *   <dd>Early bird price of the entire event.</dd>
   * 
   *   <dt>string `sid_reason`</dt>
   *   <dd>
   * Is used for testing purposes.
   *
   *   </dd>
   * 
   *   <dt>bool `text_age_restrict`</dt>
   *   <dd>Text message of the restriction based on age rules.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the event.</dd>
   * 
   *   <dt>string|null `url_book`</dt>
   *   <dd>
   *     Link to the start of the booking wizard to book the closed session from this event or the entire event.
   * 
   * Can be `null` if there is no available for booking sessions.
   *   </dd>
   * 
   *   <dt>string `xml_description`</dt>
   *   <dd>Description of the event.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_event_list = [];

  /**
   * List of location keys applied by filter.
   *
   * @get get
   * @var string[]|null
   */
  public $a_location = null;

  /**
   * List of staff keys applied by filter.
   *
   * @get get
   * @var string[]|null
   * @deprecated Use {@link EventListModel::$a_uid_staff} instead.
   */
  public $a_staff = null;

  /**
   * List of time day applied by filter {@link WlScheduleTimeSid}.
   *
   * @get get
   * @var int[]|null
   */
  public $a_time = null;

  /**
   * List of staff UIDs applied by filter.
   *
   * `null` if the filter by staff is not applied.
   *
   * Cannot be specified together with {@link EventListModel::$a_staff}.
   *
   * @get get
   * @var string[]|null
   */
  public $a_uid_staff = null;

  /**
   * List of IDs to include/exclude virtual events.
   * If the only ID is {@link YesNoSid::YES}, only virtual events are included.
   * If the only ID is {@link YesNoSid::NO}, only in-person events are included.
   * Otherwise, no filtering is done.
   *
   * @get get
   * @var int[]|null
   */
  public $a_virtual = null;

  /**
   * The end date of the range from which a list of events should be retrieved.
   *
   * `null` if the range has no end date.
   *
   * @get get
   * @var string|null
   */
  public $dl_end = null;

  /**
   * The start date of the range from which a list of events should be retrieved.
   *
   * `null` if the range has no start date.
   *
   * @get get
   * @var string|null
   */
  public $dl_start = null;

  /**
   * Defines how the event availability flag filter should be applied.
   *
   * One of {@link AFlagSid} constants.
   *
   * * {@link AFlagSid::ON} to show only available events.
   * * {@link AFlagSid::OFF} to show only unavailable events.
   * * {@link AFlagSid::ALL} to show all events (available and unavailable).
   *
   * @get get
   * @var int
   */
  public $id_flag = 3;

  /**
   * Determines whether the endpoint is used for backend mode.
   *
   * @get get
   * @var bool
   */
  public $is_backend = false;

  /**
   * Model cache reset flag.
   *
   * @get get
   * @put get
   * @var bool
   */
  public $is_cache_reset = false;

  /**
   * `true` to show even event restricted by booking policies; `false` to show available events only.
   *
   * @get get
   * @var bool
   */
  public $is_ignore_requirement = false;

  /**
   * Determines whether you need to retrieve a list of event sessions regardless of the tab specified in {@link EventListModel::$k_class_tab}.
   *
   * * `true` - retrieves a list regardless of the specified tab.
   * * `false` - retrieves a list only for the specific tab.
   *
   * @get get
   * @var bool
   */
  public $is_tab_all = false;

  /**
   * The event business key to retrieve a list of all event sessions in business.
   *
   * `null` to retrieve events from {@link EventListModel::$k_location}.
   *
   * @get get
   * @put get
   * @var string|null
   */
  public $k_business = null;

  /**
   * The event class key to retrieve a list of all event sessions of a specific class.
   * `null` to retrieve a list of event sessions of all classes.
   *
   * @get get
   * @var string|null
   */
  public $k_class = null;

  /**
   * The class tab key to retrieve a list of event sessions from a specific tab only.
   * An empty value to retrieve a list of event sessions that don't belong to any tab.
   *
   * Will be ignored in next cases:
   * * {@link EventListModel::$k_skin} specified.
   * * {@link EventListModel::$is_tab_all} is `true`.
   *
   * @get get
   * @var string
   */
  public $k_class_tab = '0';

  /**
   * The event location key to retrieve a list of all event sessions in a specific location.
   *
   * Required if {@link EventListModel::$k_business} isn't specified.
   * `null` if you need to retrieve a list of event sessions in all locations of {@link EventListModel::$k_business}.
   *
   * @get get
   * @var string|null
   */
  public $k_location = null;

  /**
   * The skin key if an event list is used for widget mode.
   *
   * {@link EventListModel::$k_class_tab} will be ignored for widget mode.
   *
   * @get get
   * @var string
   */
  public $k_skin = '0';

  /**
   * Search string to filter events by name.
   *
   * @get get
   * @var string
   */
  public $text_search = '';

  /**
   * The user key.
   * Required to apply specific user rules such as age restrictions.
   *
   * @get get
   * @put get
   * @var string|null
   */
  public $uid = '0';
}

?>