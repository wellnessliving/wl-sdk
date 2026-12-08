<?php

namespace WellnessLiving\Studio\Task\Branch;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Runs a build for creation a new branch or delete an existing branch for the specified task.
 *
 * @method WlModelRequest get() Returns a list of branches for accessible projects.  Lists all active branches in projects where the current user has the branch view privilege.
 */
class BranchListModel extends WlModelAbstract
{
  /**
   * List of branch. One element contains: 
   *
   * <dl>
   *   <dt>string[] `a_path`</dt>
   *   <dd>
   *     Information about paths into which catalogs are cloned/copied.
   *    
   *    The paths of SVN alone: the items of `GitHub` are left out, so a branch of `GitHub` alone has none.
   *   </dd>
   * 
   *   <dt>string `dtu_create`</dt>
   *   <dd>Date when branch was created.</dd>
   * 
   *   <dt>string|null `k_deploy_instance`</dt>
   *   <dd>
   *     Key of deployment instance. 
   * `null` for a branch of `GitHub` alone, which needs no deployment instance.
   *   </dd>
   * 
   *   <dt>string `k_task`</dt>
   *   <dd>Task key. </dd>
   * 
   *   <dt>string `text_create`</dt>
   *   <dd>Formatted time interval when branch was created.</dd>
   * 
   *   <dt>string `text_fio`</dt>
   *   <dd>Task author name.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the task.</dd>
   * 
   *   <dt>string `url_task`</dt>
   *   <dd>URL of the task.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_data = [];
}

?>