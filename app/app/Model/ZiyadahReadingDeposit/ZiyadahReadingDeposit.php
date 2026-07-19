<?php

namespace App\Model\ZiyadahReadingDeposit;

use Illuminate\Database\Eloquent\Model;

class ZiyadahReadingDeposit extends Model
{
    protected $table = 'tbl_ziyadah_reading_deposits';

    protected $fillable = [
        'siswa_id',
        'surah_begin_id',
        'ayat_begin',
        'surah_end_id',
        'ayat_end',
        'memorization_submitted_at',
    ];

    protected $dates = [
        'memorization_submitted_at',
    ];
}