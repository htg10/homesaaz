<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PearlStudentDetails extends Model
{
    protected $connection = 'pearlstay';
    protected $table = 'studentdet';
    protected $primaryKey = 'StudentDetID';
    public $timestamps = false;
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'FirstName',
        'LastName',
        'Address',
        'FatherName',
        'RoomNo',
        'BedNo',
        'RentAmt',
        'RentDate',
        'StudentImage',
        'SMobileNo',
        'StartingDate',
        'EndDate',
    ];
}