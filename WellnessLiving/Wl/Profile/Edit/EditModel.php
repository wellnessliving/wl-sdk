<?php

namespace WellnessLiving\Wl\Profile\Edit;

use WellnessLiving\Core\Geo\ComboboxModel;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Family\Relation\WlFamilyRelationSid;
use WellnessLiving\Wl\Field\FieldLevelEnum;
use WellnessLiving\Wl\Field\WlFieldGeneralSid;
use WellnessLiving\Wl\Field\WlFieldTypeSid;
use WellnessLiving\Wl\Login\Member\MemberIntentsSid;
use WellnessLiving\Wl\Mode\ModeSid;
use WellnessLiving\Wl\Profile\RegisterSourceSid;

/**
 * Gets information about a client profile. This endpoint can also edit or create a profile.
 *
 * The POST and PUT methods accept and save the system field Date of birth whatever its level for the entry point,
 * also when the business does not ask for it there. The other fields hidden for the entry point are not accepted.
 *
 * The GET method returns the profile fields for a specified user or a blank set of fields for a new user of a
 * given business:
 *
 * * If the GET method is used with a valid UID greater than 0, the method will return a list of fields with the
 *   values of the specified user.
 * * If the GET method is used with a UID set to 0, a list of profile fields will be returned for the specified
 *   business. A user in WellnessLiving can be in multiple businesses. There are some fields common among all business
 *   and others specific to one business.
 *
 * The type of field is described in `id_field_type`, which will be one of the {@link WlFieldTypeSid} constants.
 * Some fields have a general type, which can have a specific format:
 * * Address - An array containing the following keys: `k_city`, `s_address`, `s_city`, and `s_postal`.
 * The `k_city` value can be retrieved via the {@link ComboboxModel} endpoint. The following is an example address array:
 *
 * * Birthday - A string containing the date in MySQL format (for example, `1987-06-05`).
 * * Email Address - An array containing the following keys:
 * <dl>
 *   <dt>bool `is_inherit`</dt>
 *   <dd>Determines whether the user shares the email address with another user.
 *   This is typically done for children who use their parent’s email (`is_inherit=1`).
 *   In general, most other cases use (`is_inherit=0`).</dd>
 *   <dt>bool `s_mail`</dt>
 *   <dd>The new email address.</dd>
 *   <dt>string `uid_mail`</dt>
 *   <dd>User key of another user when adding an email inheritance.</dd>
 * </dl>
 *
 * @method WlModelRequest get() Returns current user profile information.  Returns the profile field definitions and current values for the specified user, or an empty  structure when creating a new account. Used to populate the profile edit form with the  correct fields, validation rules, and inheritance options for the business.
 * @method WlModelRequest post() Creates a new user.  Registers a new user in the business using the submitted profile field values, enforces  IP-based registration rate limiting, and handles family relations and phone or address  inheritance. Returns the identifier of the newly created account.
 * @method WlModelRequest put() Updates values of profile fields.  Saves the updated profile field values for the existing user, propagates phone and address  inheritance changes, triggers relevant notifications, and re-indexes the user for search.
 */
class EditModel extends WlModelAbstract
{
  /**
   * A list of fields to change. Values are the new field values. Specific values depend on an individual field type.
   * Some fields may be strings while others are arrays. If a composite field is changed, all fields should be specified
   * (for example, if you change your address, you'll need to specify the city). Keys are the `k_field` values.
   *
   * The system field Date of birth is accepted and saved whatever its level for the entry point, also when the
   * business does not ask for it there. The other fields hidden for the entry point are not accepted.
   *
   * @put post
   * @var array
   */
  public $a_change = [];

  /**
   * List of validation errors. `null` if no error occurred.
   * Each element: 
   *
   * <dl>
   *   <dt>string `code`</dt>
   *   <dd>Error code identifying the type of validation failure.</dd>
   * 
   *   <dt>string `field`</dt>
   *   <dd>Field identifier that caused the error.</dd>
   * 
   *   <dt>string `message`</dt>
   *   <dd>Human-readable error message.</dd>
   * </dl>
   * @get result,error
   * @post result,error
   * @var array[]|null
   */
  public $a_error_list;

  /**
   * Family relation data for the newly created user.
   * `null` if no family relation is required: 
   *
   * <dl>
   *   <dt>int `id_family_relation`</dt>
   *   <dd>Relation type. One of {@link WlFamilyRelationSid} constants.</dd>
   * 
   *   <dt>bool `is_relative_pay`</dt>
   *   <dd>`true` if the relative will pay for this user; `false` or absent otherwise.</dd>
   * 
   *   <dt>bool `not_virtual`</dt>
   *   <dd>
   *     `true` if the new user gets a login of their own. When the email of the new user is their own (not
   * inherited) and no {@link EditModel::$text_password} is given, the login is created without a password, and
   * the welcome email carries a link to set the password while the welcome notification of the business is on.
   * Ignored when the email is inherited.
   * `false` or absent to create a login of their own only when {@link EditModel::$text_password} is given.
   *   </dd>
   * 
   *   <dt>string `uid_from`</dt>
   *   <dd>
   *     User key of the relative (must be the currently logged-in user).
   * 
   *   </dd>
   * </dl>
   * @post post
   * @var array|null
   */
  public $a_family_relation = null;

  /**
   * Information for user's photo.
   * It is necessary to save simultaneously user and photo in staff member mode.
   *
   * Attention!
   * Data from this field is taken directly from a POST somewhere in the depths of the photo upload.
   *
   * @post post
   * @var array
   */
  public $a_image_upload = [];

  /**
   * List of intent identifiers. Each element is one of {@link MemberIntentsSid} constants.
   *
   * Available only for leads added by CAASI agent.
   *
   * @post post
   * @put post
   * @var int[]
   */
  public $a_intents = [];

  /**
   * A copy of the {@link EditModel::$a_change}.
   * This is used for POST requests when creating a new user.
   *
   * The system field Date of birth is accepted and saved whatever its level for the entry point, also when the
   * business does not ask for it there. The other fields hidden for the entry point are not accepted.
   *
   * @post post
   * @var array
   */
  public $a_new = [];

  /**
   * An array contained with information about phone inheritance.
   * The array has the following structure:
   *
   * <dl>
   *   <dt>bool `is_phone_inherit`</dt>
   *   <dd>
   *     Indicates weather to inherit phone numbers from relative or not. `1` if phone inheritance is needed, '0' otherwise.
   *   </dd>
   * 
   *   <dt>string `text_relative`</dt>
   *   <dd>Relative's name.</dd>
   * 
   *   <dt>string `uid_relative`</dt>
   *   <dd>User key of relative.</dd>
   * </dl>
   * @get result
   * @post post
   * @put post
   * @var array
   */
  public $a_phone_inherit = [];

  /**
   * The values and structure of all fields. Array keys are field IDs (`k_field`).
   * Array values are the field values.
   *
   * By default, only fields matching the current entry point (register source) are returned.
   * Set {@link EditModel::$is_field_all} to `true` to return every active, non-removed field
   * regardless of entry-point filtering, with the `id_level_*` values included.
   * Set {@link EditModel::$is_level_all} to `true` to also return the fields hidden for the entry point while keeping
   * the audience filter.
   *
   * The array has the following structure:
   *
   * <dl>
   *   <dt>int `id_field_general`</dt>
   *   <dd>
   *     The ID of a system field. One of the {@link WlFieldGeneralSid} constants.
   * This value is only defined if `id_field_type`={@link WlFieldTypeSid::GENERAL}.
   *   </dd>
   * 
   *   <dt>int `id_level_booking`</dt>
   *   <dd>Requirement for a case when a client books a service. One of {@link FieldLevelEnum} members.</dd>
   * 
   *   <dt>int `id_level_guest`</dt>
   *   <dd>Requirement for a case when a guest books or buys. One of {@link FieldLevelEnum} members.</dd>
   * 
   *   <dt>int `id_level_purchase`</dt>
   *   <dd>Requirement for a case when a client makes a purchase. One of {@link FieldLevelEnum} members.</dd>
   * 
   *   <dt>int `id_level_relationship`</dt>
   *   <dd>Requirement for a case when a client adds a relationship. One of {@link FieldLevelEnum} members.</dd>
   * 
   *   <dt>int `id_level_signup`</dt>
   *   <dd>Requirement for a case when a client signs up. One of {@link FieldLevelEnum} members.</dd>
   * 
   *   <dt>bool `is_require`</dt>
   *   <dd>
   *     Indicates whether the value of this field is required. This will be `1` if required or `0` if the field is optional.
   *   **Deprecated. Use `id_level_booking`, `id_level_guest`, `id_level_purchase`, `id_level_relationship` or
   *       `id_level_signup` instead.**
   *   </dd>
   * 
   *   <dt>int `id_field_type`</dt>
   *   <dd>The type of field. One of the {@link WlFieldTypeSid} constants.</dd>
   * 
   *   <dt>string `k_field`</dt>
   *   <dd>The field ID (`k_field`). A copy of the key of this array element.</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>The title of the field.</dd>
   * 
   *   <dt>mixed `x_value`</dt>
   *   <dd>The value of the field. This value is defined by individual fields.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_structure;

  /**
   * Whether current user can change password of the given user or not.
   * If client is part of multiple businesses, then staff of the business can only request reset of the password,
   * but cannot change it.
   *
   * @get result
   * @var bool
   */
  public $can_password_change = false;

  /**
   * Family role for a new user. One of {@link WlFamilyRelationSid} constants.
   * Not `null` only for a case of relative registration.
   *
   * @get get
   * @var int|null
   */
  public $id_family_relation = null;

  /**
   * ID of source mode. One of {@link ModeSid} constants.
   *
   * @post get
   * @var int|null
   */
  public $id_mode = null;

  /**
   * Registration source ID.
   * One of {@link RegisterSourceSid} constants.
   *
   * Used only to register new clients.
   * * If the client is already authorized, the field value will not be used.
   * * If the client is not authorized and no value is set, {@link RegisterSourceSid::SELF} will be used.
   *
   * {@link RegisterSourceSid::KIOSK} is the Self Registration Kiosk. It is used also when a staff member or an
   * administrator is signed in: the fields, their order and whether they are required follow the sign-up settings
   * for every role, and the Email is always asked. When nobody is signed in and a new main contact is registered
   * (no relative and no existing account is given), the Email and {@link EditModel::$text_password} are required.
   * A staff member is asked for no password, and the GET method returns no short form for a staff member.
   *
   * @get get
   * @post get
   * @put get
   * @var int|null
   */
  public $id_register_source = null;

  /**
   * `true` if the A2P 10DLC registration feature is enabled for this business, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_a2p;

  /**
   * Whether the address be inherited.
   * `true` if address inherit, `false` to remove inheritance.
   * `null` if not explicitly set (PUT only: preserves the current state).
   *
   * @get result
   * @post get
   * @put get
   * @var bool|null
   */
  public $is_address_inherit = null;

  /**
   * `true` to throw an exception in a case of validation error; `false` to not throw.
   *
   * @post post
   * @var bool
   */
  public $is_exception_throw = false;

  /**
   * `true` to return all active, non-removed profile fields of the business regardless of entry-point filtering
   * (register source, level `DONT_ASK`, booking-and-purchase, and family-relation applies-to filters are skipped).
   * The `id_level_*` values are still included in each field element of {@link EditModel::$a_structure}.
   *
   * `false` (default) to apply the normal entry-point filtering based on {@link EditModel::$id_register_source}.
   *
   * @get get
   * @var bool
   */
  public $is_field_all = false;

  /**
   * `true` to also return the profile fields that are hidden for the entry point given by
   * {@link EditModel::$id_register_source}: the fields with the level `DONT_ASK` for this entry point, and, for the
   * booking-and-purchase entry point, the fields without the booking-and-purchase flag. Their `id_level_*` values
   * are returned in each field element of {@link EditModel::$a_structure}.
   *
   * The audience (applies-to) filter still applies: it is based on the relations of the profile, or on
   * {@link EditModel::$id_family_relation} for a new profile. The active, removed, visibility, SPA, vaccination and
   * removed-login filters still apply too. `is_require` is still resolved from the level of the entry point.
   *
   * Has no effect when {@link EditModel::$is_field_all} is `true`.
   *
   * `false` (default) to apply the normal entry-point filtering.
   *
   * @get get
   * @var bool
   */
  public $is_level_all = false;

  /**
   * Indicates whether to display the full profile edit form or the short version.
   * This is assumed to be used only in user registration mode.
   *
   * @get result
   * @post get
   * @var bool
   */
  public $is_short = 0;

  /**
   * This will be `true` to sign in a created user. Otherwise, this will be `false`.
   *
   * @post post
   * @var bool
   */
  public $is_sing_in = false;

  /**
   * `true` - user agreed to receive marketing SMS;
   * `false` - otherwise.
   *
   * Only matters if {@link EditModel::$is_sms_subscription_presented} is `true`.
   *
   * @post post
   * @var bool
   */
  public $is_sms_subscription_marketing = false;

  /**
   * `true` - user was shown checkboxes to subscribe to marketing and transactional sms messages.
   *   This means we need to modify his subscription based on the values in these fields.
   * `false` - otherwise. This means we should not change subscription settings.
   *
   * @post post
   * @var bool
   */
  public $is_sms_subscription_presented = false;

  /**
   * `true` - user agreed to receive transactional SMS;
   * `false` - otherwise.
   *
   * Only matters if {@link EditModel::$is_sms_subscription_presented} is `true`.
   *
   * @post post
   * @var bool
   */
  public $is_sms_subscription_transactional = false;

  /**
   * Indicates whether to display the form as a user or as a staff member.
   * Staff members may have access to different fields than the user.
   *
   * @get get
   * @post get
   * @put get
   * @var bool
   */
  public $is_staff = false;

  /**
   * The key of the business you're editing.
   *
   * An empty value will return the system-wide fields.
   *
   * @get get
   * @post get
   * @put get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the lead source.
   *
   * `null` if not defined.
   *
   * When creating or editing a user:
   *
   * @get result
   * @post get
   * @put get
   * @var string|null
   */
  public $k_lead_source = null;

  /**
   * Exception class name.
   * `null` if there was no mistake.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $s_class;

  /**
   * Code of the error.
   * `null` if there was no mistake.
   *
   * @field code
   * @get result
   * @post result
   * @var string|null
   */
  public $s_code;

  /**
   * Status of the request.
   * `null` if there was no mistake.
   *
   * @field status
   * @post result
   * @var string|null
   */
  public $s_status;

  /**
   * Compound key delimited with a colon. First part is the business key where the selected client exists.
   * Second part is the uid of the already existing user we want to add. Empty if a non-existent client is being added.
   *
   * @post get
   * @var string
   */
  public $text_business_uid_key = '';

  /**
   * Error message.
   * `null` if there was no mistake.
   *
   * @field message
   * @get result
   * @post result
   * @var string|null
   */
  public $text_message;

  /**
   * The password to be set for a new user.
   *
   * Required when {@link EditModel::$id_register_source} is {@link RegisterSourceSid::KIOSK}, nobody is signed in and
   * a new main contact is registered: without it the request is refused with the code `password-empty`.
   *
   * @post post
   * @var string
   */
  public $text_password = '';

  /**
   * The key of the user to edit.
   *
   * If empty, an empty form will be displayed to add a new user.
   *
   * @get get
   * @post get,result
   * @put get
   * @var string
   */
  public $uid = '';

  /**
   * The UID of an existing user in another business to add to the current business.
   *
   * @post get
   * @var string
   */
  public $uid_existed = '';

  /**
   * UID of the user, whose address was inherited by the existing client we want to add.
   * Empty if non-existent user is being added or user to add is the one, whose address is inherited.
   * `null` If the address is not inherited.
   *
   * @get result
   * @post get
   * @put get
   * @var string|null
   */
  public $uid_inherit_address = null;

  /**
   * UID of the user, whose email was inherited by the existing client we want to add.
   * Empty if non-existent user is being added or user to add is the one, whose email is inherited.
   *
   * @post get
   * @var string
   */
  public $uid_relative_key = '';
}

?>