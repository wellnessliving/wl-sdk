<?php

namespace WellnessLiving\Wl;

/**
 * Wellnessliving-wide privileges.
 *
 * Last Used ID: 262.
 */
abstract class WlPrivilegeSid
{
  /**
   * Allows user to view, create or edit knowledge base entries, or conversational flows used by the AI Agent.
   */
  const AI_AGENT_KNOWLEDGE_BASE = 225;

  /**
   * Allows user to view reporting and analytics data related to AI Agent performance or usage.
   *
   * @deprecated Use {@link WlPrivilegeSid::MANAGE_CAASI_CONVERSATION} instead.
   */
  const AI_AGENT_REPORTS = 226;

  /**
   * Allows user to modify configuration or conversational flows used by the AI Agents.
   */
  const AI_AGENT_SETTINGS = 227;

  /**
   * Allows user to create, update, or cancel AI Agent subscription plans.
   */
  const AI_AGENT_SUBSCRIPTIONS = 228;

  /**
   * View banner alert message on dashboard.
   */
  const ALERT_MESSAGE = 142;

  /**
   * Book appointments for clients with negative account balances.
   */
  const APPOINTMENT_BOOK_NEGATIVE = 209;

  /**
   * Unpaid appointment booking.
   */
  const APPOINTMENT_BOOK_UNPAID = 167;

  /**
   * Book appointments for clients with an unsigned waiver.
   */
  const APPOINTMENT_BOOK_UNSIGNED = 203;

  /**
   * Edit appointment at my location.
   */
  const APPOINTMENT_EDIT = 50;

  /**
   * Change/View all appointment.
   */
  const APPOINTMENT_FOREIGN = 49;

  /**
   * Edit appointment schedule.
   *
   * @deprecated Use instead {@link WlPrivilegeSid::SCHEDULE_FUTURE_APPOINTMENT} and {@link WlPrivilegeSid::SCHEDULE_PAST_APPOINTMENT}.
   */
  const APPOINTMENT_PERIOD = 51;

  /**
   * View appointment.
   */
  const APPOINTMENT_VIEW = 52;

  /**
   * Ability to assign billing and diagnostic codes to appointments.
   *
   * Allows to select codes of the central billing code list and to search and apply ICD diagnostic codes.
   *
   * @title Can assign billing and diagnostic codes to appointments
   */
  const BILLING_CODE_ASSIGN = 252;

  /**
   * Ability to add a temporary custom billing code at the appointment booking.
   *
   * The code exists for that booking only: it shows up on the receipt, but is not saved to the central billing code
   * list. Adding a code to the central list requires {@link WlPrivilegeSid::BUSINESS_POLICY} instead.
   *
   * @title Can create one-time custom codes on appointments
   */
  const BILLING_CODE_TEMPORARY = 253;

  /**
   * Ability to book clients outside their current paid period.
   */
  const BOOK_OUTSIDE_PAID_PERIOD = 141;

  /**
   * Ability to book clients over capacity during or after the services have been scheduled.
   */
  const BOOK_OVER_CAPACITY = 154;

  /**
   * Ability to book assets which are booked for another service or set as unavailable.
   */
  const BOOK_UNAVAILABLE_ASSETS = 138;

  /**
   * Ability to schedule staff members who are booked for another service or set as unavailable.
   */
  const BOOK_UNAVAILABLE_STAFF = 137;

  /**
   * Ability to book clients into recurring services even if they do not have an applicable Purchase Option to cover all visits.
   */
  const BOOK_UNPAID_RECURRING_APPOINTMENT = 231;

  /**
   * Ability to book clients into recurring services even if they do not have an applicable Purchase Option to cover all visits.
   */
  const BOOK_UNPAID_RECURRING_CLASS = 232;

  /**
   * Unpaid asset recurring booking.
   */
  const BOOK_UNPAID_RECURRING_RESOURCE = 233;

  /**
   * Manage business.
   */
  const BUSINESS_EDIT = 1;

  /**
   * Change business email settings.
   */
  const BUSINESS_EMAIL = 117;

  /**
   * Change business policies.
   */
  const BUSINESS_POLICY = 120;

  /**
   * Change available services in business.
   */
  const BUSINESS_SERVICE = 118;

  /**
   * Change services privileges apply.
   */
  const BUSINESS_SERVICE_APPLY = 145;

  /**
   * Change services privileges apply (third button requires second privilege).
   */
  const BUSINESS_SERVICE_APPLY_CUSTOM = 165;

  /**
   * Change Design Settings.
   */
  const BUSINESS_SKIN = 19;

  /**
   * Change business SMS settings.
   */
  const BUSINESS_SMS = 169;

  /**
   * Change business URLs.
   */
  const BUSINESS_URL = 119;

  /**
   * Change business online waiver.
   */
  const BUSINESS_WAIVER = 121;

  /**
   * Perform Cash Out.
   */
  const CASH_OUT = 82;

  /**
   * Edit deposits while perform Cash Out.
   */
  const CASH_OUT_DEPOSIT = 83;

  /**
   * Perform editing of Cash Out.
   */
  const CASH_OUT_EDIT = 84;

  /**
   * Manage clients' Credit Cards.
   */
  const CC_MANAGE = 35;

  /**
   * Manage clients' Credit Cards manually.
   */
  const CC_MANAGE_MANUAL = 208;

  /**
   * Edit class schedule.
   */
  const CLASS_ATTENDANCE = 48;

  /**
   * Book classes for clients with negative account balances.
   */
  const CLASS_BOOK_NEGATIVE = 210;

  /**
   * Add clients to the attendance list of a service, even if they do not have an applicable purchase option.
   */
  const CLASS_BOOK_UNPAID = 79;

  /**
   * Book classes for clients with an unsigned waiver.
   */
  const CLASS_BOOK_UNSIGNED = 201;

  /**
   * Edit classes at my location.
   */
  const CLASS_EDIT = 3;

  /**
   * Allows overriding certain class fields (capacity, price, etc.) when schedule is added.
   */
  const CLASS_EDIT_SESSIONS = 238;

  /**
   * Change/View all classes.
   */
  const CLASS_FOREIGN = 17;

  /**
   * Lock search bar on class attendance list.
   */
  const CLASS_LOCK_SEARCH = 152;

  /**
   * Edit class schedule.
   *
   * @deprecated Use instead {@link WlPrivilegeSid::SCHEDULE_FUTURE_CLASS} and {@link WlPrivilegeSid::SCHEDULE_PAST_CLASS}.
   */
  const CLASS_PERIOD = 5;

  /**
   * Allows a staff member to see other staff members' class sessions on the schedule in read-only mode
   *  while the Classes scope is set to only their own schedules.
   */
  const CLASS_SCHEDULE_VIEW = 246;

  /**
   * Add and view client's contact logs.
   */
  const CONTACT_LOG_MANAGE = 135;

  /**
   * Add, remove, and edit gift cards.
   */
  const COUPON = 31;

  /**
   * Delete shared dashboard.
   */
  const DASHBOARD_DELETE = 131;

  /**
   * Edit shared dashboard.
   */
  const DASHBOARD_EDIT = 130;

  /**
   * Share dashboard.
   */
  const DASHBOARD_SHARE = 129;

  /**
   * Add, remove and edit discount codes.
   */
  const DISCOUNT_CODE = 76;

  /**
   * Configure Constant Contact settings.
   */
  const EML_CONSTANT_CONTACT = 123;

  /**
   * Configure MailChimp settings.
   */
  const EML_MAILCHIMP = 122;

  /**
   * Edit class schedule.
   */
  const ENROLLMENT_ATTENDANCE = 55;

  /**
   * Book events for clients with negative account balances.
   */
  const ENROLLMENT_BOOK_NEGATIVE = 211;

  /**
   * Add clients to the attendance list of a service, even if they do not have an applicable purchase option.
   */
  const ENROLLMENT_BOOK_UNPAID = 80;

  /**
   * Book events for clients with an unsigned waiver.
   */
  const ENROLLMENT_BOOK_UNSIGNED = 202;

  /**
   * Edit classes at my location.
   */
  const ENROLLMENT_EDIT = 54;

  /**
   * Allows overriding certain event fields (capacity, price, etc.) when schedule is added.
   */
  const ENROLLMENT_EDIT_SESSIONS = 239;

  /**
   * Change/View all classes.
   */
  const ENROLLMENT_FOREIGN = 53;

  /**
   * Lock search bar on enrollment attendance list.
   */
  const ENROLLMENT_LOCK_SEARCH = 153;

  /**
   * Allows a staff member to see other staff members' event sessions on the schedule in read-only mode
   *  while the Events scope is set to only their own schedules.
   */
  const ENROLLMENT_SCHEDULE_VIEW = 247;

  /**
   * Manage Enterprise Cloud Fees.
   */
  const ENTERPRISE_CLOUD_FEES = 207;

  /**
   * Allows to manage leaderboard in the `FitBuilder` addon.
   *
   * @deprecated Use {@link WlPrivilegeSid::FITBUILDER_WORKOUT_MANAGE} instead.
   */
  const FITBUILDER_LEADERBOARD = 190;

  /**
   * Allows to subscribe to `FitBuilder` subscription addon.
   */
  const FITBUILDER_SUBSCRIPTION = 189;

  /**
   * Allows to assign workouts from the `FitBuilder` addon to different services.
   *
   * @deprecated Use {@link WlPrivilegeSid::FITBUILDER_WORKOUT_MANAGE} instead.
   */
  const FITBUILDER_WORKOUT_ASSIGN = 188;

  /**
   * Allows to add, edit and remove workouts in the `FitBuilder` addon.
   */
  const FITBUILDER_WORKOUT_MANAGE = 187;

  /**
   * Allow Staff members to view/complete forms for clients from any location.
   */
  const FORM_ALL = 177;

  /**
   * Amend apply to privilege.
   *
   * @internal Don't use this privilege directly.
   */
  const FORM_AMEND_ACCESS = 198;

  /**
   * Allow staff members to make modifications to completed forms on the client profile.
   */
  const FORM_AMEND_COMPLETED = 194;

  /**
   * Allow staff members to make modifications to completed forms on the client profile for all clients.
   */
  const FORM_AMEND_COMPLETED_ALL = 195;

  /**
   * Allow staff members to make modifications to completed forms on the client profile for clients at staff location.
   */
  const FORM_AMEND_COMPLETED_LOCATION = 196;

  /**
   * Allow staff members to make modifications to completed forms on the client profile for self clients.
   */
  const FORM_AMEND_COMPLETED_MY_CLIENTS = 197;

  /**
   * Allow staff members to fill in forms for clients.
   */
  const FORM_COMPLETE = 178;

  /**
   * Allow staff members to add, edit and delete forms.
   */
  const FORM_MANAGE = 160;

  /**
   * Allow Staff members to view/complete forms for clients that belong to them through service offerings.
   */
  const FORM_MY_CLIENTS = 175;

  /**
   * Allow Staff members to view/complete forms for clients that belong to the location that they are selected to work at.
   */
  const FORM_MY_LOCATION = 176;

  /**
   * Allow staff members to delete forms from the client’s profile.
   */
  const FORM_RESPONSE_DELETE = 199;

  /**
   * Allow staff members to view form responses.
   */
  const FORM_VIEW_RESPONSE = 161;

  /**
   * Add holidays.
   */
  const HOLIDAY = 7;

  /**
   * Allows to import clients from a CSV file.
   */
  const IMPORT_CLIENT = 215;

  /**
   * Set up and modify Autymate integration.
   */
  const INTEGRATION_AUTYMATE = 163;

  /**
   * Access to view Bridge Athletic integration.
   */
  const INTEGRATION_BRIDGE_ATHLETIC_ACCESS = 251;

  /**
   * Access to set up and change Bridge Athletic integration.
   */
  const INTEGRATION_BRIDGE_ATHLETIC_MANAGE = 250;

  /**
   * Set up and modify Brivo integration.
   */
  const INTEGRATION_BRIVO = 179;

  /**
   * Access to set up and change quickbooks integration.
   */
  const INTEGRATION_QUICKBOOKS = 249;

  /**
   * Enroll into and manage the WellnessLiving Achieve App. These settings are located under Setup > Achieve Client App.
   */
  const INTERFACE_ACHIEVE_APP = 87;

  /**
   * Modify the look and functionality business’s widgets. These settings are located within Setup > Widgets.
   */
  const INTERFACE_WIDGET_EDIT = 39;

  /**
   * View the look and functionality business’s widgets. These settings are located within Setup > Widgets.
   */
  const INTERFACE_WIDGET_VIEW = 110;

  /**
   * Permission to Receive or Adjust quantity from the Inventory On Hand Report.
   */
  const INVENTORY_UPDATE = 157;

  /**
   * Add leads.
   *
   * Allows a staff member to add a lead from the App Drawer. Without this privilege the Add Lead button is hidden.
   * Leads that come from lead capture widgets, the API and integrations are not affected.
   */
  const LEAD_ADD = 255;

  /**
   * Manage lead creation settings.
   *
   * Allows a staff member to change what happens when a staff member adds a lead, in Setup > Leads > Lead Creation.
   * Without this privilege the page is view only.
   */
  const LEAD_CREATION_SETTINGS_MANAGE = 257;

  /**
   * Manage lead sources and fields.
   *
   * Allows a staff member to edit the list of lead sources and the fields shown when adding a lead, in
   * Setup > Leads > Lead Sources and Lead Fields. Without this privilege these pages are view only.
   */
  const LEAD_SOURCE_MANAGE = 258;

  /**
   * Change lead stage.
   *
   * Allows a staff member to move leads and clients between lead stages. Without this privilege the stage is shown
   * as read-only text. Automations still move leads on their own.
   */
  const LEAD_STAGE_CHANGE = 256;

  /**
   * Manage lead stages.
   *
   * Allows a staff member to add, edit, reorder and delete lead stages, in Setup > Leads > Lead Stages. Without this
   * privilege the page is view only.
   */
  const LEAD_STAGE_MANAGE = 259;

  /**
   * Manage my locations except General information.
   */
  const LOCATION_EDIT = 9;

  /**
   * Manage tab Location -> General.
   */
  const LOCATION_EDIT_GENERAL = 126;

  /**
   * Manage all locations.
   */
  const LOCATION_FOREIGN = 8;

  /**
   * Manage franchise locations.
   */
  const LOCATION_FRANCHISE = 109;

  /**
   * Add client notes and warnings.
   */
  const LOGIN_NOTE = 11;

  /**
   * Flag clients.
   */
  const LOGIN_NOTE_RESTRICT = 12;

  /**
   * View service add-ons.
   */
  const LOGIN_PRODUCT_VIEW = 206;

  /**
   * Logs view.
   */
  const LOG_VIEW = 101;

  /**
   * Access to send mails and sms to clients.
   */
  const MAIL_SEND = 75;

  /**
   * Manage announcements.
   */
  const MANAGE_ANNOUNCEMENT = 200;

  /**
   * Only the staff roles with this permission provided are able to edit/add/delete the business billing information.
   */
  const MANAGE_BILLING_INFORMATION = 134;

  /**
   * View, manage, and analyze CAASI-led conversations.
   */
  const MANAGE_CAASI_CONVERSATION = 229;

  /**
   * Manage hardware readers.
   */
  const MANAGE_READERS = 181;

  /**
   * Enable, disable, and edit daily deals.
   */
  const MARKETING_DD = 43;

  /**
   * Settings pertaining to all automated marketing to clients.
   */
  const MARKETING_EMAIL = 42;

  /**
   * Allows to subscribe to email marketing subscription plans and manage existing subscriptions.
   */
  const MARKETING_SUBSCRIPTION = 237;

  /**
   * Enabling this permission for a role will enable making and receiving calls in Message Center.
   */
  const MESSAGES_CALLS = 173;

  /**
   * Enabling this permission for a role will enable the role to use the ‘Assign to’ field and assign a conversation to a staff member.
   */
  const MESSAGES_CONVERSATIONS = 174;

  /**
   * Enabling this permission for a role will grant access to the inbox tab including viewing and sending messages in the Message Center.
   */
  const MESSAGES_MANAGE = 170;

  /**
   * Enabling this permission for a role will grant access to the Settings tab including modifying phone number(s) for the business.
   */
  const MESSAGES_SETTINGS = 171;

  /**
   * Enabling this permission for a role will grant access and changes to the Subscription Plans tab.
   */
  const MESSAGES_SUBSCRIPTION = 172;

  /**
   * Receive new appointment booking / request notification.
   */
  const NOTIFICATION_APPOINTMENT_BOOK = 60;

  /**
   * Receive Appointment Booked (AI Agent) notification.
   */
  const NOTIFICATION_APPOINTMENT_BOOKED_AI = 218;

  /**
   * Receive appointment cancellation notification.
   */
  const NOTIFICATION_APPOINTMENT_CANCEL = 61;

  /**
   * Receive appointment change notification.
   */
  const NOTIFICATION_APPOINTMENT_CHANGE = 59;

  /**
   * Receive Appointment Requested (AI Agent) notification.
   */
  const NOTIFICATION_APPOINTMENT_REQUEST_AI = 220;

  /**
   * Receive Billing Related Query notification.
   */
  const NOTIFICATION_BILLING_RELATED_QUERY = 224;

  /**
   * Receive Cancellation Requested (AI Agent) notification.
   */
  const NOTIFICATION_CANCELLATION_REQUEST_AI = 222;

  /**
   * Receive class attendance list.
   */
  const NOTIFICATION_CLASS_ATTENDANCE = 56;

  /**
   * Receive client class booking notification.
   */
  const NOTIFICATION_CLASS_BOOK = 57;

  /**
   * Receive Class Booked (AI Agent) notification.
   */
  const NOTIFICATION_CLASS_BOOKED_AI = 219;

  /**
   * Receive Class Booking Requested (AI Agent) notification.
   */
  const NOTIFICATION_CLASS_BOOK_AI = 221;

  /**
   * Receive client class cancellation notification.
   */
  const NOTIFICATION_CLASS_CANCEL = 58;

  /**
   * Receive event attendance list.
   */
  const NOTIFICATION_EVENT_ATTENDANCE = 62;

  /**
   * Receive client event booking notification.
   */
  const NOTIFICATION_EVENT_BOOK = 63;

  /**
   * Receive client event cancellation notification.
   */
  const NOTIFICATION_EVENT_CANCEL = 64;

  /**
   * Permissions apply to all appointment schedules.
   */
  const NOTIFICATION_FOREIGN = 65;

  /**
   * Receive new lead capture widget notification.
   */
  const NOTIFICATION_LEAD_CAPTURE = 159;

  /**
   * Receive Lead Capture (AI Agent) notification.
   */
  const NOTIFICATION_LEAD_CAPTURE_AI = 217;

  /**
   * Staff with this role will receive the membership cancel mails.
   *
   * @see RsMailSid::PROMOTION_MEMBERSHIP_CANCEL_STAFF
   */
  const NOTIFICATION_MEMBERSHIP_CANCEL = 214;

  /**
   * Receive Membership or Purchase Options Query notification.
   */
  const NOTIFICATION_MEMBERSHIP_QUERY = 223;

  /**
   * Receive CAASI Phone Call Received (AI Agent) notification.
   */
  const NOTIFICATION_PHONE_AGENT_CALL_RECEIVED = 248;

  /**
   * Staff with this role will receive emails about reward prizes.
   *
   * @see RsMailSid::REWARD_PRIZE_STAFF
   */
  const NOTIFICATION_PRIZE_REDEMPTION = 90;

  /**
   * Staff with this role will receive the inventory mails.
   *
   * @see RsMailSid::PURCHASE_PRODUCT_INVENTORY
   */
  const NOTIFICATION_PRODUCT_INVENTORY = 77;

  /**
   * Receive new quiz notification form staff.
   */
  const NOTIFICATION_QUIZ = 162;

  /**
   * Staff with this role will receive belt promotion notifications.
   */
  const NOTIFICATION_RANK_READY = 260;

  /**
   * Staff with this role will receive notifications that a recurring appointment series is about to end.
   *
   * @title Receive recurring appointment ending notification
   */
  const NOTIFICATION_RECURRING_ENDING = 262;

  /**
   * Staff with this role will receive notifications that some visits of a recurring appointment could not be booked.
   *
   * @title Receive recurring appointment not booked notification
   */
  const NOTIFICATION_RECURRING_NOT_BOOKED = 261;

  /**
   * Staff with this role will receive customer review notifications.
   */
  const NOTIFICATION_REVIEW = 66;

  /**
   * Staff with this role will receive the sale receipts mails.
   *
   * @see RsMailSid::SALE_STAFF
   */
  const NOTIFICATION_SALE_STAFF = 136;

  /**
   * Receive Staff Callback Request notification.
   */
  const NOTIFICATION_STAFF_CALLBACK_REQUEST = 216;

  /**
   * Override late cancel and no show fees.
   */
  const OVERRIDE_FEE = 164;

  /**
   * Override make-up passes.
   *
   * Allows a staff member to choose whether a make-up pass is issued when cancelling a visit for a client.
   * Without this privilege the Make-up Passes policy of the business applies as it is set.
   */
  const OVERRIDE_MAKEUP_PASS = 254;

  /**
   * Manage partner program.
   */
  const PARTNER_PROGRAM_MANAGE = 94;

  /**
   * Access to Payment Processing.
   */
  const PAYMENT_PROCESSING = 166;

  /**
   * Allows staff to select multiple clients and post a single bulk transaction for a store item.
   */
  const PERFORM_BULK_BILLING = 245;

  /**
   * Permission to perform Physical Inventory Count.
   */
  const PHYSICAL_INVENTORY_COUNT = 156;

  /**
   * Staff member with this role will be able to send postcards.
   */
  const POSTCARD_SEND = 88;

  /**
   * Delete shared power searches.
   */
  const POWER_SEARCH_DELETE = 106;

  /**
   * Edit shared power searches.
   */
  const POWER_SEARCH_EDIT = 105;

  /**
   * Share power searches with other staff members.
   */
  const POWER_SEARCH_SHARE = 107;

  /**
   * Ability to request subscription plan for custom website.
   */
  const PRESENCE = 149;

  /**
   * Edit products but not product name and description.
   */
  const PRODUCT_DESCRIPTION_EDIT = 113;

  /**
   * Add, remove, and edit products in the online store.
   */
  const PRODUCT_MANAGE = 34;

  /**
   * Manage all clients.
   */
  const PROFILE_ALL = 24;

  /**
   * This permission allows users to delete client profiles.
   */
  const PROFILE_DELETE = 230;

  /**
   * This permission allows users to view client details throughout the interface.
   */
  const PROFILE_DETAIL = 67;

  /**
   * Manage profile client groups (only create, delete and rename a group).
   */
  const PROFILE_GROUP_MANAGE = 69;

  /**
   * Manage client group members (only members, not a group itself).
   */
  const PROFILE_GROUP_MEMBER_MANAGE = 191;

  /**
   * Merge client profiles.
   */
  const PROFILE_MERGE = 213;

  /**
   * Manage clients from my location.
   */
  const PROFILE_MY_LOCATION = 86;

  /**
   * View client’s upcoming and past schedule.
   */
  const PROFILE_SCHEDULE = 205;

  /**
   * Manage profile client type.
   */
  const PROFILE_TYPE_EDIT = 68;

  /**
   * Manage all clients.
   */
  const PROFILE_VIEW = 13;

  /**
   * Manage progress log.
   */
  const PROGRESS_LOG_MANAGE = 102;

  /**
   * Edit progress log in profile.
   */
  const PROGRESS_LOG_PROFILE = 104;

  /**
   * Add, remove, and edit purchase options and packages for services.
   */
  const PROMOTION_MANAGE = 25;

  /**
   * Allows to edit only base information about purchase option.
   */
  const PROMOTION_MANAGE_BASE = 127;

  /**
   * Access to edit client purchases (passes and memberships).
   */
  const PURCHASE_EDIT = 93;

  /**
   * Access to view client purchases (passes and memberships).
   */
  const PURCHASE_VIEW = 92;

  /**
   * Allow to see alerts.
   */
  const RECEIVE_ALERT = 193;

  /**
   * Access to view reports for all staff.
   *
   * If staff has no this privilege then he can view only reports for them self.
   */
  const REPORT_ALL = 71;

  /**
   * Reports attendance.
   */
  const REPORT_ATTENDANCE = 27;

  /**
   * Reports client.
   */
  const REPORT_CLIENT = 26;

  /**
   * Reports with cash closeout information.
   */
  const REPORT_CLOSEOUT = 85;

  /**
   * Export and print button in reports.
   */
  const REPORT_EXPORT_PRINT = 186;

  /**
   * Reports with franchise information.
   */
  const REPORT_FRANCHISE = 108;

  /**
   * Wellness Programs reports.
   */
  const REPORT_INSURANCE = 115;

  /**
   * Ability to generate, export and import insurance reimbursement files.
   */
  const REPORT_INSURANCE_FILE = 155;

  /**
   * Reports emails.
   */
  const REPORT_MAIL = 30;

  /**
   * Reports sales.
   */
  const REPORT_SALE = 29;

  /**
   * Ability to view purchase report for specific user.
   */
  const REPORT_SALE_USER = 125;

  /**
   * Reports staff.
   */
  const REPORT_STAFF = 28;

  /**
   * Manage assets.
   */
  const RESOURCE = 37;

  /**
   * Book assets for clients with negative account balances.
   */
  const RESOURCE_BOOK_NEGATIVE = 212;

  /**
   * Unpaid asset booking.
   */
  const RESOURCE_BOOK_UNPAID = 168;

  /**
   * Book assets for clients with an unsigned waiver.
   */
  const RESOURCE_BOOK_UNSIGNED = 204;

  /**
   * Mark client reviews as inappropriate and respond to customer comments.
   */
  const REVIEW_FLAG = 18;

  /**
   * Create contests on the leaderboard.
   */
  const REWARD_LEADERBOARD = 44;

  /**
   * Rules related to point accumulation.
   */
  const REWARD_POINT_MANAGE = 46;

  /**
   * Clear the total accumulated points for all clients.
   */
  const REWARD_POINT_RESET = 45;

  /**
   * Define prizes and the number of points that are required to redeem.
   */
  const REWARD_PRIZE = 47;

  /**
   * Enable SABA single sign on and create SABA accounts.
   */
  const SABA = 116;

  /**
   * View canceled classes from the schedule.
   */
  const SCHEDULE_CANCELED_CLASS = 139;

  /**
   * View canceled classes from the schedule.
   */
  const SCHEDULE_CANCELED_ENROLLMENT = 140;

  /**
   * Scheduling and editing future sessions of the appointments.
   */
  const SCHEDULE_FUTURE_APPOINTMENT = 95;

  /**
   * Scheduling sessions of the assets.
   */
  const SCHEDULE_FUTURE_ASSETS = 128;

  /**
   * Scheduling and editing future sessions of the classes.
   */
  const SCHEDULE_FUTURE_CLASS = 96;

  /**
   * Scheduling and editing future sessions of the events.
   */
  const SCHEDULE_FUTURE_EVENT = 99;

  /**
   * Scheduling and editing past sessions of the appointments.
   */
  const SCHEDULE_PAST_APPOINTMENT = 97;

  /**
   * Scheduling and editing past sessions of the classes.
   */
  const SCHEDULE_PAST_CLASS = 98;

  /**
   * Scheduling and editing past sessions of the events.
   */
  const SCHEDULE_PAST_EVENT = 100;

  /**
   * View a summary of projected and earned service revenue generated from scheduled and completed sessions.
   */
  const SCHEDULE_SUMMARY_REVENUE_SERVICE = 234;

  /**
   * View a summary of projected pay from upcoming sessions and earned pay from completed sessions, based on the staff’s schedule.
   */
  const SCHEDULE_SUMMARY_REVENUE_STAFF = 235;

  /**
   * Allows sign service agreement.
   */
  const SERVICE_AGREEMENT_SIGN = 133;

  /**
   * View, modify and delete shop categories.
   */
  const SHOP_CATEGORY = 78;

  /**
   * Modify the clock-in and clock-out times for staff members.
   */
  const STAFF_CLOCK = 32;

  /**
   * Add, remove, and edit staff profiles.
   */
  const STAFF_EDIT = 14;

  /**
   * Edit own staff profile.
   */
  const STAFF_EDIT_OWN = 150;

  /**
   * Modify pay rates for products and Purchase Options.
   */
  const STAFF_MODIFY_RATES_PRODUCT = 184;

  /**
   * Modify pay rates for services.
   */
  const STAFF_MODIFY_RATES_SERVICE = 183;

  /**
   * Modify the clock-in and clock-out times for your own staff profile.
   */
  const STAFF_MY_CLOCK = 192;

  /**
   * Add, remove, and edit staff pay rates.
   */
  const STAFF_PAY_ALL = 20;

  /**
   * Change staff role on the staff edit page.
   */
  const STAFF_ROLE_CHANGE = 72;

  /**
   * Edit staff role on the staff role page.
   */
  const STAFF_ROLE_EDIT = 124;

  /**
   * Create/Edit/Remove staff working hours.
   */
  const STAFF_WORKING_HOURS = 144;

  /**
   * Allow staff to override staff commission at the point of sale.
   */
  const STORE_COMMISSION_OVERRIDE = 185;

  /**
   * Temporarily modify the price of products and services at the point of sale.
   */
  const STORE_PRICE = 41;

  /**
   * Access to the point of sale store to facilitate the sale of products and services.
   */
  const STORE_SELL = 40;

  /**
   * Access to view and edit store settings.
   */
  const STORE_SETTINGS_EDIT = 143;

  /**
   * Add, remove, and edit supplier profiles.
   */
  const SUPPLIER_MANAGE = 114;

  /**
   * Access to add tasks.
   */
  const TASK_ADD = 111;

  /**
   * Access to view all tasks for all members.
   */
  const TASK_ALL = 70;

  /**
   * Access to edit tasks.
   */
  const TASK_EDIT = 112;

  /**
   * Access to transaction details.
   */
  const TRANSACTION_DETAIL = 81;

  /**
   * Access to edit transaction.
   */
  const TRANSACTION_EDIT = 89;

  /**
   * Access to refund transaction.
   */
  const TRANSACTION_REFUND = 91;

  /**
   * Access to enroll clients in tuition plans via the enrollment wizard.
   *
   * @title Enroll clients in tuition plans
   */
  const TUITION_ENROLL = 242;

  /**
   * Add, remove, and edit tuition plans, their settings, and assigned instances.
   *
   * @title Edit Tuition Plans
   */
  const TUITION_MANAGE = 243;

  /**
   * Cancel a client's tuition plan from the Clients tab, stopping all future installments and optionally revoking remaining session access.
   *
   * @title Cancel participants from plans
   */
  const TUITION_PAYMENT_CANCEL = 244;

  /**
   * Access to view the tuition plan list and plan details.
   *
   * @title View tuition plans
   */
  const TUITION_VIEW = 241;

  /**
   * Access to view and change list of video categories.
   */
  const VIDEO_CATEGORY = 146;

  /**
   * Access to view and change videos in the business video library.
   */
  const VIDEO_SETUP = 147;

  /**
   * View the Balance History & Statements tab and generate or email account statements on
   * the client profile or the Balance Due Report.
   */
  const VIEW_BALANCE_HISTORY_STATEMENTS = 240;

  /**
   * Set up and modify FitLIVE integration.
   */
  const VIRTUAL_SETUP = 158;

  /**
   * Access to edit, delete visit notes.
   */
  const VISIT_NOTE_EDIT = 74;

  /**
   * Access to view visit notes.
   */
  const VISIT_NOTE_VIEW = 73;

  /**
   * Access to WellnessLiving Academy.
   */
  const WELLNESSLIVING_ACADEMY = 151;

  /**
   * Allow access to manage integration with Zapier.
   */
  const ZAPIER = 180;
}

?>