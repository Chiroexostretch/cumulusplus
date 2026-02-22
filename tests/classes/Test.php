<?php

namespace Initbiz\CumulusPlus\Tests\Classes;

use Initbiz\CumulusCore\Models\Cluster;
use October\Rain\Database\Model;
use Initbiz\CumulusPlus\Models\File;
use Initbiz\CumulusCore\Traits\ClusterFiltrable;

Class Test extends Model
{
    use ClusterFiltrable;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'initbiz_cumuluscore_tests';

    public $attachMany = [
        'photos' => File::class
    ];

    public $belongsTo = [
        'cluster' => Cluster::class
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'cluster_id' => 'integer',
    ];
}
