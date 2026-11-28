<?php

namespace WellnessLiving\Wl\Lead\Stage;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Tells what moving a client into a lead stage is going to do, so that a staff member can confirm the change.
 *
 * Nothing is changed. The stage itself is changed by {@link LeadStageUserModel}. The caller is expected to ask only
 * about a stage the client is not in yet.
 *
 * @method WlModelRequest get() Finds out what moving the client into the lead stage is going to do.  The client must not be in the stage yet. The caller is expected to ask only about a stage the client is not in yet. The client must be a member of the business, or a franchise client of it: a traveller or an enterprise client. The access to the profile of the client is not checked, because the Lead Management report and the Recent Leads widget call this check too, and a check of the profile could block a stage change that they allow now.
 */
class LeadStageImpactModel extends WlModelAbstract
{
  /**
   * Automations the client is added to by the change.
   *
   * <dl>
   *   <dt>string `k_automation`</dt>
   *   <dd>Automation key. </dd>
   * 
   *   <dt>string `text_description`</dt>
   *   <dd>Description of the automation. Empty string if the automation has no description.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Name of the automation.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_automation_start = [];

  /**
   * Automations the client is removed from by the change.
   *
   * <dl>
   *   <dt>string `k_automation`</dt>
   *   <dd>Automation key. </dd>
   * 
   *   <dt>string `text_description`</dt>
   *   <dd>Description of the automation. Empty string if the automation has no description.</dd>
   * 
   *   <dt>string `text_lead_stage_exit`</dt>
   *   <dd>
   *     Name of the stage the automation moves the client into when the client leaves it. Empty string when the
   * automation does not move clients anywhere, when the client is already in that stage after the change, or
   * when the move is backward and the automation does not allow it.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Name of the automation.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_automation_stop = [];

  /**
   * Type of the stage the client is moved into. One of {@link LeadStageTypeSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_lead_stage_type = 0;

  /**
   * Whether the change must be confirmed by the staff member.
   *
   * `true` if the change starts or stops an automation, or moves the client into a `Won` or `Lost` stage which
   * is counted by the Lead Management report. `false` if the change has no such effect and can be saved at once.
   *
   * @get result
   * @var bool
   */
  public $is_confirm = false;

  /**
   * Whether the business has client groups which convert their clients into a `Won` or `Lost` stage.
   *
   * Such groups never change a stage which a staff member set by hand, so the staff member may be told about it.
   * Always `false` for a stage of another type, and for a business without the Marketing Suite subscription,
   * because the groups do not convert clients then.
   *
   * @get result
   * @var bool
   */
  public $is_member_group = false;

  /**
   * Business key.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the lead stage to move the client into.
   *
   * @get get
   * @var string
   */
  public $k_lead_stage = '';

  /**
   * First name of the client, or the full name if the client has no first name.
   *
   * @get result
   * @var string
   */
  public $text_name_first = '';

  /**
   * Name of the lead stage the client is moved into.
   *
   * @get result
   * @var string
   */
  public $text_title = '';

  /**
   * Key of the client who is moved.
   *
   * @get get
   * @var string
   */
  public $uid = '';
}

?>