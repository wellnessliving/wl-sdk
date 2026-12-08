<?php

namespace WellnessLiving\Studio\Task\Branch;

use WellnessLiving\Studio\Stand\StandStatusSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Runs a build for creation a new branch or delete an existing branch for the specified task.
 *
 * @method WlModelRequest delete() Changes a status of the branch for the specified task in the database and runs build for deleting a branch.  Sets branch status to deleting and starts the `BranchDelete` build on the deployment instance. Returns the build log URL on success.  For a child task only merging of its own revisions is allowed. See `namespace.Studio/Task/Branch/doc/branch-child-task.md`.  The items of `GitHub` are ended first <i>({@link \Studio\Task\Branch\BranchGithub::itemEndAll()})</i>: an item whose branch is gone or merged is removed, its merged branch deleted on `GitHub`, and an unmerged one refuses the request. The build merges and deletes the paths of SVN alone; a branch of `GitHub` alone has no build, and its record goes with its last item.
 * @method WlModelRequest get() Returns branch status and data for a task.  Retrieves `id_branch_status`, `id_stand_status`, and additional branch data for the specified task.
 * @method WlModelRequest post() Registers a new branch for the specified task in the database and runs a build for creating a branch.  Validates the task, deployment instance, and microservice, then creates a branch record and starts the  `BranchCreate` build. Returns the build log URL on success.  The paths of `GitHub` get their refs first, made by this request, and are written into the branch record; the build copies the paths of SVN alone. A branch of `GitHub` alone is ready at once, with no build and no instance. A branch of `GitHub` alone that is ready, of a task that is no layer, gets the chosen paths of `GitHub` of its environment added the same way.
 * @method WlModelRequest put() Updates branch data for a task.  Saves additional branch data (`a_branch_data`) for the branch of the specified task.
 */
class BranchModel extends WlModelAbstract
{
  /**
   * Addition information about branch and related entities.
   * Has an arbitrary structure.
   *
   * `string` if it needs to set an empty value.
   * `null` will not change.
   *
   * @get result
   * @post post
   * @put post
   * @var array|string|null
   */
  public $a_branch_data = null;

  /**
   * The own paths of the microservice that get the branch, each given by its key in the paths of the environment of
   * the microservice .
   *
   * The key is the name of the directory into which the compilation server downloads the path, for example `wlshared`
   * for `"wlshared": "wl-thoth-wlshared/stable/"`; it is not the path and not the repository (two paths of SVN may lie
   * in one repository). One key, one own path: a repository of `GitHub`, or a path of SVN.
   *
   * Empty means every own path of the environment, the request of a branch made before this field: allowed only for an
   * environment whose own paths are all on SVN.
   *
   * @post post
   * @var array<string>
   */
  public $a_path_key = [];

  /**
   * Branch status, one of {@link BranchStatusSid}.
   *
   * @get result
   * @var int|null
   */
  public $id_branch_status = null;

  /**
   * Mode of the `BranchDelete` build.
   *
   * @delete get
   * @var int
   * @see BranchDeleteModeSid
   */
  public $id_build_mode = 1;

  /**
   * Stand status, one of {@link StandStatusSid}.
   *
   * `null` if not initialized and will be ignored.
   *
   * @get result
   * @var int|null
   */
  public $id_stand_status = null;

  /**
   * Whether the user confirms that the branches of `GitHub` that exist already with the names of the branch of the task
   * are taken as they are.
   *
   * `false`: where such a branch exists, the branch is not created, and the error `branch-exist` lists those branches,
   * each with a warning where it does not hold the current tip of its source. `true`: they become the branches of the
   * task as they are, and the others are created.
   *
   * @post post
   * @var bool
   */
  public $is_exist_confirm = false;

  /**
   * Deployment instance key which creates/deletes a branch for the specified task.
   *
   * Empty for a branch of `GitHub` alone: only a path of SVN is copied and merged by a build of the instance.
   *
   * @delete get
   * @post get
   * @var string
   */
  public $k_deploy_instance = '';

  /**
   * A microservice key.
   *
   * @post get
   * @var string
   */
  public $k_microservice = '';

  /**
   * Task key within which a branch should be created/deleted.
   *
   * @delete get
   * @get get,result
   * @post get
   * @put get
   * @var string
   */
  public $k_task = '';

  /**
   * A microservice environment for create branch.
   *
   * @max-length 128
   * @post get
   * @var string
   */
  public $s_environment = '';

  /**
   * Url to build page.
   *
   * Empty string means that build is not started.
   *
   * @delete result
   * @post result
   * @var string
   */
  public $url_build = '';
}

?>