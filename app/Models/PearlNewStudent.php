<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PearlNewStudent extends Model
{
    protected $connection = 'pearlstay';
    protected $table = 'StudentNewAdmission';
    protected $primaryKey = 'NewAdmissionID';
    public $timestamps = false;
    protected $fillable = [
        'FirstName',
        'LastName',
        'MobileNo',
        'Addarcard',
        'Vaccination',
        'AddharCardAtt',
        'Icard',
        'Location',
        'FatherName',
        'MotherName',
        'FatherMobileNo',
        'MotherMobileNo',
        'Remarks',
        'TrfToMain',
    ];
}