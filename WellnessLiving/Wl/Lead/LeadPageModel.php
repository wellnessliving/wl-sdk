<?php

namespace WellnessLiving\Wl\Lead;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Mode\ModeSid;

/**
 * Reads and saves the settings of the Leads page of a business.
 *
 * The GET returns the lead creation settings and the lead fields. The POST saves them together with the lead sources.
 * Both methods need the access to the Leads page of the business.
 *
 * @method WlModelRequest get() Gets the lead creation settings and the lead fields of a business.  Returns the settings applied to a new lead (the welcome email and the promotion given to the lead) and the profile fields of the form of a new lead, with their order and whether they are active and required. The values are returned only for a business on the Advanced plan or higher, the same as the POST saves them. The business is taken from {@link \Wl\Lead\LeadPageApi::$k_business_get}.
 * @method WlModelRequest post() Saves the lead creation settings, the lead fields and the lead sources of a business.  Saves only the parts that are sent; each part needs its own privilege of the Leads section. The lead creation settings and the lead fields need the Advanced plan or higher: a request with them for a business below it is refused, and nothing of the request is saved. The lead sources are saved only when Marketing Suite is active for the business, and are skipped otherwise.
 */
class LeadPageModel extends WlModelAbstract
{
  /**
   * List of lead fields: the profile fields of the form of a new lead.
   *
   * The GET returns all of them. The POST saves the rows that are sent; an empty list leaves the lead fields
   * unchanged. Saving the lead fields needs the privilege to manage the lead sources and the Advanced plan or higher.
   * Every element has the following keys: 
   *
   * <dl>
   *   <dt>string `html_title`</dt>
   *   <dd>Title of the field. Set in the answer of the GET; the POST ignores it.</dd>
   * 
   *   <dt>int `i_sort`</dt>
   *   <dd>Field position on the lead page.</dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>`true` if the field is active and should be displayed on the lead form, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_require`</dt>
   *   <dd>`true` if the field is required, `false` otherwise.</dd>
   * 
   *   <dt>string `k_field`</dt>
   *   <dd>Field key. </dd>
   * </dl>
   * @get result
   * @post post
   * @var array[]
   */
  public $a_lead_field = [];

  /**
   * List of Lead Sources.
   *
   * The POST saves them only when Marketing Suite is active for the business, and skips them otherwise. Saving them
   * needs the privilege to manage the lead sources.
   *
   * <dl>
   *   <dt>int `i_sort`</dt>
   *   <dd>Sorting order. A positive number.</dd>
   * 
   *   <dt>int|null `id_lead_source`</dt>
   *   <dd>
   *     System-defined Lead Source ID. One of the {@link ModeSid} constants.
   * `null` if it is a custom Lead Source.
   *   </dd>
   * 
   *   <dt>string `k_lead_source`</dt>
   *   <dd>
   *     Key of the lead source. Empty for a new lead source.
   * 
   *   </dd>
   * 
   *   <dt>string|null `k_skin`</dt>
   *   <dd>
   *     Key of the skin of the lead capture widget. Required for a new lead source whose `id_lead_source` is
   * {@link ModeSid::WIDGET}. Empty or `null` for other lead sources.
   * 
   *   </dd>
   * 
   *   <dt>string `s_id`</dt>
   *   <dd>Identifier of the row on the client side. An error of the row names the field `[s_id]-text_title`.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Name of a custom Lead Source. Empty for a system-defined Lead Source, which can not be renamed.</dd>
   * </dl>
   * @post post
   * @var array[]
   */
  public $a_lead_source = [];

  /**
   * Business key, taken by the POST from the request body.
   *
   * The GET takes the business from {@link LeadPageModel::$k_business_get} instead.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * Business key, taken by the GET from the URL.
   *
   * The POST takes the business from {@link LeadPageModel::$k_business} instead.
   *
   * @get get
   * @var string
   */
  public $k_business_get = '';

  /**
   * Settings for added leads.
   *
   * The GET always returns them: the default ones when the business has not saved them yet (the welcome email is
   * sent and no promotion is given). The POST saves them when they are sent; `null` (not sent) leaves them
   * unchanged. Saving them needs the privilege to manage the lead creation settings and the Advanced plan or higher.
   *
   * @field a_lead_setting
   * @get result
   * @post post
   * @var LeadSettingEntity|array|null
   */
  public $o_lead_setting = null;
}

?>