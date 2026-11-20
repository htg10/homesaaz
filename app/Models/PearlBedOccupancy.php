<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PearlBedOccupancy extends Model
{
    protected $connection = 'pearlstay';
    protected $table = 'BedOccupancy';
    protected $primaryKey = 'BedOccupancyID';
    public $timestamps = false;
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'LocationName',
        'Letout',
        'Vaccant',
        'TOTALBED',
    ];
}