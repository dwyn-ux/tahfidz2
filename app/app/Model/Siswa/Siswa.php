<?php

namespace App\Model\Siswa;

use Illuminate\Support\Facades\Auth;

use App\Model\User\User;
use App\Model\SiswaHasSurah\SiswaHasSurah;
use App\Model\Surah\Surah;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\ModelNotFoundException;

class Siswa extends Model
{
    protected $table = 'tbl_siswa';
    protected $guard_name = 'web';

    const TYPE_IQRO = 10;
    const TYPE_QURAN = 20;
    const TYPE_ZIYADAH = self::TYPE_IQRO;
    const TYPE_MUTQIN = self::TYPE_QURAN;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'siswa_name',
        'class_id',
        'memorization_type',
        'nis'
    ];

    public static $rules = [
        'siswa_name' => 'required',
        'class_id' => 'required | integer',
        'memorization_type' => 'required | integer',
        'nis' => 'required | unique:tbl_siswa,nis'
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     *
     */
    public static function validateSiswa($class_id,$siswa_name,$siswa_id=null)
    {
        if($siswa_id != null)
        {
            $data = self::where('class_id',$class_id)->where('siswa_name',$siswa_name)->whereNotIn('id',[$siswa_id])->first();
        }
        else
        {
            $data = self::where('class_id',$class_id)->where('siswa_name',$siswa_name)->first();
        }

        if($data != null)
        {
            return true;
        }

        return false;
    }

    /**
     *
     */
    public function getClass()
    {
        return $this->hasOne('App\Model\StudentClass\StudentClass','id','class_id');
    }

    /**
     *
     */
    public function getAssessment()
    {
        return $this->belongsTo('App\Model\AssementLog\AssementLog');
    }



    public static function getAll($search=null)
    {
        $user = Auth::user();

        if($user->account_type == User::ACCOUNT_TYPE_TEACHER)
        {
            return self::where('siswa_name', 'like', '%'.$search.'%')->join('tbl_class', 'tbl_siswa.class_id', '=', 'tbl_class.id')->select('tbl_siswa.id', 'tbl_siswa.siswa_name','tbl_siswa.memorization_type','tbl_siswa.class_id')->where('teacher_id',$user->id)->get();
        }
        else
        {
            return self::where('siswa_name', 'like', '%'.$search.'%')->get();
        }
    }

    /**
     *
     */
    public static function getHafalanMeaning($memorization_type)
    {
        switch ($memorization_type) {
            case Siswa::TYPE_IQRO:
                return 'Ziyadah';
            case Siswa::TYPE_QURAN:
                return 'Mutqin';
            default:
                return '';
        }
    }

    /**
     * Hitung total ayat yang sudah dihafal oleh siswa ini.
     */
    public function getTotalMemorizedAyat()
    {
        $total = 0;
        $records = SiswaHasSurah::where('siswa_id', $this->id)
            ->selectRaw('surah_id, COUNT(DISTINCT ayat) as cnt')
            ->groupBy('surah_id')
            ->get();

        foreach ($records as $r) {
            $surah = Surah::find($r->surah_id);
            if ($surah) {
                $total += min($r->cnt, $surah->total_ayat);
            } else {
                $total += $r->cnt;
            }
        }

        return $total;
    }

    /**
     * Hitung total ayat Al-Quran (dari tbl_surah).
     */
    public static function getTotalQuranAyat()
    {
        return Surah::sum('total_ayat');
    }

}
