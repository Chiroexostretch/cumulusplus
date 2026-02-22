<?php

namespace Initbiz\CumulusPlus\Models;

use Model;
use RainLab\User\Models\User;
use Initbiz\InitDry\Classes\Helpers;
use Initbiz\CumulusCore\Models\Cluster;
use Initbiz\CumulusCore\Classes\Helpers as CumulusHelpers;

/**
 * UserPreference Model
 */
class UserPreference extends Model
{
    /**
     * @var string The database table used by the model.
     */
    public $table = 'initbiz_cumulusplus_user_preferences';

    public $jsonable = ['value'];

    /**
     * @var array Guarded fields
     */
    protected $guarded = ['*'];

    /**
     * @var array Fillable fields
     */
    protected $fillable = ['item', 'user_id', 'cluster_id'];

    /**
     * Get user preference model for user
     *
     * @param string $item
     * @param User $user
     * @return UserPreference
     */
    public static function getModel($item, $user = null)
    {
        if (empty($user)) {
            $user = Helpers::getUser();
        }

        $model = Self::where('item', $item)
            ->where('user_id', $user->id)
            ->firstOrCreate([
                'item'    => $item,
                'user_id' => $user->id,
            ]);

        return $model;
    }

    /**
     * Get user preference model for user in cluster
     *
     * @param string $item
     * @param Cluster $cluster
     * @param User $user
     * @return UserPreference
     */
    public static function getModelWithCluster($item, $cluster = null, $user = null)
    {
        if (empty($cluster)) {
            $cluster = CumulusHelpers::getCluster();
        }

        if (empty($user)) {
            $user = Helpers::getUser();
        }

        $preference = Self::where('item', $item)
            ->where('user_id', $user->id)
            ->where('cluster_id', $cluster->id)
            ->firstOrCreate([
                'item'       => $item,
                'user_id'    => $user->id,
                'cluster_id' => $cluster->id,
            ]);

        return $preference;
    }

    /**
     * Get user preference
     *
     * @param string $item
     * @param User $user
     * @return mixed
     */
    public static function get(string $item, $user = null)
    {
        $preference = Self::getModel($item, $user);

        return $preference->value;
    }

    /**
     * Set user preference
     *
     * @param string $item
     * @param array|Collection $value
     * @param User $user
     * @return void
     */
    public static function set(string $item, $value, $user = null)
    {
        $preference = Self::getModel($item, $user);

        $preference->value = $value;

        $preference->save();
    }

    /**
     * Get user preference for the cluster
     *
     * @param string $item
     * @param Cluster $cluster
     * @param User $user
     * @return mixed
     */
    public static function getWithCluster(string $item, $cluster = null, $user = null)
    {
        $preference = Self::getModelWithCluster($item, $cluster, $user);

        return $preference->value;
    }

    /**
     * Set user preference for the current cluster
     *
     * @param string $item
     * @param array|Collection $value
     * @param Cluster $cluster
     * @param User $user
     * @return void
     */
    public static function setWithCluster(string $item, $value, $cluster = null, $user = null)
    {
        $preference = Self::getModelWithCluster($item, $cluster, $user);

        $preference->value = $value;

        $preference->save();
    }
}
