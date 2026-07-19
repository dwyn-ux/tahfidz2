<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use App\Model\User\User;

use App\Model\Siswa\Siswa;
use App\Model\StudentClass\StudentClass;
use App\Model\SiswaHasParent\SiswaHasParent;
use App\Model\SiswaHasAbsensi\SiswaHasAbsensi;
use App\Http\Resources\Siswa\SiswaResource;
use App\Model\Attendance\Attendance;

use App\Model\Iqro\Iqro;
use App\Model\SiswaHasIqro\SiswaHasIqro;

use App\Model\Surah\Surah;
use App\Model\SiswaHasSurah\SiswaHasSurah;

use App\Model\AssessmentLog\AssessmentLog;
use App\Model\ZiyadahReadingDeposit\ZiyadahReadingDeposit;
use App\Http\Requests\Assessment\AssessmentRequest;


class AssessmentController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application index.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            if ($this->getUserLogin()->account_type == User::ACCOUNT_TYPE_TEACHER) {
                $data = Siswa::where('teacher_id', $this->getUserLogin()->id)
                    ->join('tbl_class', 'tbl_siswa.class_id', '=', 'tbl_class.id')
                    ->get(['tbl_siswa.id', 'siswa_name', 'memorization_type', 'class_id']);
            } elseif ($this->getUserLogin()->account_type == User::ACCOUNT_TYPE_PARENT) {
                $siswaIds = SiswaHasParent::where('parent_id', $this->getUserLogin()->id)->pluck('siswa_id');
                $data = Siswa::whereIn('id', $siswaIds)->get(['id', 'siswa_name', 'memorization_type', 'class_id']);
            } else {
                $data = Siswa::all();
            }

            return Datatables::of($data)

                ->addColumn('action', function ($row) {
                    if ($this->getUserLogin()->account_type == User::ACCOUNT_TYPE_PARENT) {
                        $btn = '<button name="btnAssessment" onclick="btnAss(' . $row->id . ')" type="button" class="btn btn-info"><span class="glyphicon glyphicon-tasks"></span></button>';
                        $pass = '<button name="btnAssessment1" onclick="btnAss1(' . $row->id . ')" type="button" class="btn btn-info"><span class="glyphicon glyphicon-calendar"></span></button>';
                         return $btn . '&nbsp' . $pass ;
                    } else {
                        $pass = '<button type="hidden" name="btnAssessment" onclick="btnAss(' . $row->id . ')" type="button" class="btn btn-info"><span class="glyphicon glyphicon-calendar"></span></button>';
                        $btn = '<button name="btnAssessment" onclick="btnAss(' . $row->id . ')" type="button" class="btn btn-info"><span class="glyphicon glyphicon-edit"></span></button>';
                    }
                    return $btn;
                    // return $btn . '&nbsp' . $pass ;
                })
                ->addColumn('memorization_type', function (Siswa $value) {
                    return Siswa::getHafalanMeaning($value->memorization_type);
                })
                ->addColumn('class_id', function (Siswa $class) {
                    return $class->getClass->class_name . ' (' . $class->getClass->angkatan . ')';
                })
                ->rawColumns(['action'])
                ->toJson();
        }

        if ($this->getUserPermission('index assessment')) {
            $this->systemLog(false, 'Mengakses Halaman Assessment');
            return view('assessment.index', ['active' => 'assessment']);
        } else {
            $this->systemLog(true, 'Gagal Mengakses Halaman Assessment');
            return view('error.unauthorized', ['active' => 'assessment']);
        }
    }


    // $siswa = SiswaHasParent::where('parent_id', $this->getUserLogin()->id)->count();
    /**
     * @return \Illuminate\Contracts\Support\Renderable
     */
    // public function assessment($id_siswa, Request $request)
    // {
    // 	$data_siswa = Siswa::findOrFail($id_siswa);


    //     if ($request->ajax())
    //     {

    //         $data = AssessmentLog::where('siswa_id',$id_siswa)->orderBy('created_at', 'desc')->get();

    //         return Datatables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('assessment', function(AssessmentLog $data) {
    //                 return $data->assessment;
    //             })
    //             ->addColumn('date', function(AssessmentLog $date) {
    //                 $date =  Carbon::parse($date->date);
    //                 return $date->format('d M Y h:i');
    //             })
    //             ->rawColumns(['action'])
    //             ->toJson();
    //     }

    //     if($this->getUserPermission('create assessment'))
    //     {
    //         if($data_siswa->memorization_type != Siswa::TYPE_IQRO)
    //         {
    //             $this->systemLog(false,'Mengakses Halaman Assessment');
    //             return view('assessment.assessment_quran',[
    //                 'active'=>'assessment',
    //                 'data_siswa'=>$data_siswa
    //             ]);
    //         }
    //         else if($data_siswa->memorization_type == Siswa::TYPE_IQRO)
    //         {
    //             $data_iqro  = Iqro::all();
    //             $iqro_arr   = [];

    //             foreach ($data_iqro as $iqro)
    //             {
    //                 $iqro_arr[$iqro->id] = $iqro->jilid_number;
    //             }

    //             $this->systemLog(false,'Mengakses Halaman Assessment');
    //             return view('assessment.assessment_iqro', [
    //                 'active'=>'assessment',
    //                 'data_siswa'=>$data_siswa,
    //                 'iqro_arr' => $iqro_arr
    //             ]);
    //         }
    //     }
    //     else
    //     {
    //         $this->systemLog(true,'Gagal Mengakses Halaman Assessment');
    //         return view('error.unauthorized', ['active'=>'assessment']);
    //     }
    // }
    /**
     * Ambil capaian terakhir siswa (surat + ayat terbesar).
     * Digunakan untuk auto-fill form capaian berikutnya.
     */
    private function getNextProgress($surah_id, $ayat)
    {
        $surah = Surah::find($surah_id);
        $next_ayat = $ayat + 1;
        $next_surah = Surah::where('id', '>', $surah_id)->orderBy('id', 'asc')->first();

        if ($surah && $next_ayat > $surah->total_ayat) {
            if ($next_surah) {
                return [
                    'surah_id' => $next_surah->id,
                    'surah_name' => $next_surah->surah_name,
                    'ayat' => 1,
                ];
            }
            return [
                'surah_id' => $surah_id,
                'surah_name' => $surah ? $surah->surah_name : '',
                'ayat' => $ayat,
            ];
        }

        return [
            'surah_id' => $surah_id,
            'surah_name' => $surah ? $surah->surah_name : '',
            'ayat' => $next_ayat,
        ];
    }

    private function getLastMemorizationProgress($id_siswa)
    {
        $last = SiswaHasSurah::where('siswa_id', $id_siswa)
            ->orderBy('surah_id', 'desc')
            ->orderBy('ayat', 'desc')
            ->first();

        return $last ? $this->getNextProgress($last->surah_id, $last->ayat) : null;
    }

    private function getLastReadingProgress($id_siswa)
    {
        $last = ZiyadahReadingDeposit::where('siswa_id', $id_siswa)
            ->orderBy('id', 'desc')
            ->first();

        return $last ? $this->getNextProgress($last->surah_end_id, $last->ayat_end) : null;
    }

    public function assessment($id_siswa, Request $request)
    {
        $data_siswa = Siswa::findOrFail($id_siswa);

        $is_ziyadah = $data_siswa->memorization_type == Siswa::TYPE_ZIYADAH;
        $last_progress = $is_ziyadah
            ? $this->getLastReadingProgress($id_siswa)
            : $this->getLastMemorizationProgress($id_siswa);
        $pending_reading = $is_ziyadah
            ? ZiyadahReadingDeposit::where('siswa_id', $id_siswa)
                ->whereNull('memorization_submitted_at')
                ->orderBy('id', 'desc')
                ->first()
            : null;

        if ($request->ajax()) {
            $data = AssessmentLog::where('siswa_id', $id_siswa)
                ->orderBy('date', 'desc')
                ->orderBy('id', 'desc')
                ->get();

            return Datatables::of($data)
                ->addColumn('assessment', function (AssessmentLog $data) {
                    return $data->assessment;
                })
                ->addColumn('date', function (AssessmentLog $date) {
                    $date =  Carbon::parse($date->date);
                    return $date->format('d M Y h:i');
                })
                ->rawColumns(['action'])
                ->toJson();
        }

        $absen = SiswaHasAbsensi::where('siswa_id', $id_siswa)->get();
        $Attendance = Attendance::all();
        $total_ayat = $data_siswa->getTotalMemorizedAyat();
        $all_surahs = Surah::orderBy('id')->get(['id', 'surah_name']);

        if ($this->getUserPermission('create assessment')) {
            $this->systemLog(false, 'Mengakses Halaman Assessment');
            return view('assessment.assessment_quran', [
                'active' => 'assessment',
                'data_siswa' => $data_siswa,
                'absen' => $absen,
                'Attendance' => $Attendance,
                'is_ziyadah' => $is_ziyadah,
                'last_progress' => $last_progress,
                'pending_reading' => $pending_reading,
                'total_ayat' => $total_ayat,
                'all_surahs' => $all_surahs,
            ]);
        } else {
            $this->systemLog(true, 'Gagal Mengakses Halaman Assessment');
            return view('error.unauthorized', ['active' => 'assessment']);
        }
    }

    public function storeZiyadahReading(Request $request)
    {
        $data = $request->validate([
            'id_siswa' => 'required|integer|exists:tbl_siswa,id',
            'surah_begin_id' => 'required|integer|exists:tbl_surah,id',
            'ayat_begin' => 'required|integer|min:1',
            'surah_end_id' => 'required|integer|exists:tbl_surah,id',
            'ayat_end' => 'required|integer|min:1',
        ]);

        $siswa = Siswa::findOrFail($data['id_siswa']);
        if ($siswa->memorization_type != Siswa::TYPE_ZIYADAH) {
            return redirect()->route('create-assessment', ['type' => $siswa->id])
                ->with('alert_error', 'Setoran bacaan hanya tersedia untuk kelas Ziyadah');
        }

        if (ZiyadahReadingDeposit::where('siswa_id', $siswa->id)->whereNull('memorization_submitted_at')->exists()) {
            return redirect()->route('create-assessment', ['type' => $siswa->id])
                ->with('alert_error', 'Selesaikan setoran hafalan dari bacaan sebelumnya');
        }

        $surah_begin = Surah::findOrFail($data['surah_begin_id']);
        $surah_end = Surah::findOrFail($data['surah_end_id']);
        if ($data['surah_begin_id'] > $data['surah_end_id']
            || ($data['surah_begin_id'] == $data['surah_end_id'] && $data['ayat_begin'] > $data['ayat_end'])
            || $data['ayat_begin'] > $surah_begin->total_ayat
            || $data['ayat_end'] > $surah_end->total_ayat) {
            return redirect()->route('create-assessment', ['type' => $siswa->id])
                ->with('alert_error', 'Rentang setoran bacaan tidak valid');
        }

        ZiyadahReadingDeposit::create([
            'siswa_id' => $data['id_siswa'],
            'surah_begin_id' => $data['surah_begin_id'],
            'ayat_begin' => $data['ayat_begin'],
            'surah_end_id' => $data['surah_end_id'],
            'ayat_end' => $data['ayat_end'],
        ]);

        return redirect()->route('create-assessment', ['type' => $siswa->id])
            ->with('alert_success', 'Setoran bacaan tersimpan. Silakan lanjutkan setoran hafalan');
    }
    public function absensi($id_siswa, Request $request)
    {
        $data_siswa = Siswa::findOrFail($id_siswa);

        if ($request->ajax()) {
            $data = AssessmentLog::where('siswa_id', $id_siswa)
                ->orderBy('date', 'desc')
                ->orderBy('id', 'desc')
                ->get();

            return Datatables::of($data)
                ->addColumn('assessment', function (AssessmentLog $data) {
                    return $data->assessment;
                })
                ->addColumn('date', function (AssessmentLog $date) {
                    $date =  Carbon::parse($date->date);
                    return $date->format('d M Y h:i');
                })
                ->rawColumns(['action'])
                ->toJson();
        }

        $absen = SiswaHasAbsensi::where('siswa_id', $id_siswa)->orderBy('date', 'desc')->get();
        $Attendance = Attendance::all();

        if ($this->getUserPermission('create assessment')) {
            if ($data_siswa->memorization_type != Siswa::TYPE_IQRO) {
                $this->systemLog(false, 'Mengakses Halaman Assessment');
            }
                $this->systemLog(false, 'Mengakses Halaman Assessment');
                return view('assessment.hafalan', [
                    'active' => 'assessment',
                    'data_siswa' => $data_siswa,
                    'absen' => $absen,
                    'Attendance' => $Attendance
                ]);
        } else {
            $this->systemLog(true, 'Gagal Mengakses Halaman Assessment');
            return view('error.unauthorized', ['active' => 'assessment']);
        }
    }


    /**
     * @return void
     */
    public function doAssessment(AssessmentRequest $request)
    {
        DB::beginTransaction();

        $status_assessment = null;
        $siswa = Siswa::findOrFail($request->get('id_siswa'));
        $reading_deposit = null;

        if ($siswa->memorization_type == Siswa::TYPE_ZIYADAH) {
            $reading_deposit = ZiyadahReadingDeposit::where('id', $request->get('reading_deposit_id'))
                ->where('siswa_id', $siswa->id)
                ->whereNull('memorization_submitted_at')
                ->first();

            if (!$reading_deposit) {
                DB::rollBack();
                return redirect()->route('create-assessment', ['type' => $siswa->id])
                    ->with('alert_error', 'Setoran bacaan harus diselesaikan lebih dahulu');
            }
        }

        {
            $id_siswa = $request->get('id_siswa');
            $surah_begin_id = $request->get('surah_begin_id');
            $ayat_begin = $request->get('ayat_begin');
            $surah_end_id = $request->get('surah_end_id');
            $ayat_end = $request->get('ayat_end');
            $note = $request->get('note');

            // validasi: surat awal harus <= surat akhir, dan range ayat valid
            if ($surah_begin_id > $surah_end_id) {
                return redirect()->route('create-assessment', ['type' => $id_siswa])->with('alert_error', 'Gagal Disimpan');
            }

            $surah_begin = Surah::findOrFail($surah_begin_id);
            $surah_end = Surah::findOrFail($surah_end_id);

            if ($surah_begin_id == $surah_end_id && $ayat_begin > $ayat_end) {
                return redirect()->route('create-assessment', ['type' => $id_siswa])->with('alert_error', 'Gagal Disimpan');
            }

            if ($ayat_begin > $surah_begin->total_ayat || $ayat_end > $surah_end->total_ayat) {
                DB::rollBack();
                return redirect()->route('create-assessment', ['type' => $id_siswa])->with('alert_error', 'Rentang ayat tidak valid');
            }

            $assessment_log = new AssessmentLog();
            $assessment_log->siswa_id = $id_siswa;
            $assessment_log->range = $surah_begin->surah_name . ':' . $ayat_begin . ' - ' . $surah_end->surah_name . ':' . $ayat_end;
            $assessment_log->date = Carbon::now();
            $assessment_log->assessment = 'Surat ' . $surah_begin->surah_name . ' ayat ' . $ayat_begin . ' s/d ' . $surah_end->surah_name . ' ayat ' . $ayat_end;
            $assessment_log->note = $note ?? '-';

            if (!$assessment_log->save()) {
                $this->systemLog(true, 'Gagal Melakukan Assessment Kepada : ' . $id_siswa . '');
                DB::rollBack();
                return redirect()->route('create-assessment', ['type' => $id_siswa])->with('alert_error', 'Gagal Disimpan');
            }

            // simpan per-surat dari surat awal sampai surat akhir
            $surahs = Surah::where('id', '>=', $surah_begin_id)
                ->where('id', '<=', $surah_end_id)
                ->orderBy('id', 'asc')
                ->get();

            foreach ($surahs as $surah) {
                $start_ayat = ($surah->id == $surah_begin_id) ? $ayat_begin : 1;
                $end_ayat = ($surah->id == $surah_end_id) ? $ayat_end : $surah->total_ayat;

                for ($ayat = $start_ayat; $ayat <= $end_ayat; $ayat++) {
                    $assessment = new SiswaHasSurah();
                    $assessment->siswa_id = $id_siswa;
                    $assessment->surah_id = $surah->id;
                    $assessment->ayat = $ayat;
                    $assessment->date = Carbon::now();
                    $assessment->note = $note;
                    $assessment->group_ayat = $surah_begin->surah_name . ':' . $ayat_begin . ' - ' . $surah_end->surah_name . ':' . $ayat_end;

                    $old_data = SiswaHasSurah::AssessmentValidation($assessment->siswa_id, $assessment->surah_id, $assessment->ayat);

                    if ($old_data != null) {
                        $assessment = $old_data;
                        $assessment->date = Carbon::now();
                        $assessment->note = $note;
                        $assessment->group_ayat = $surah_begin->surah_name . ':' . $ayat_begin . ' - ' . $surah_end->surah_name . ':' . $ayat_end;
                        $status_assessment = 'RENEW';

                        if (!$assessment->save()) {
                            DB::rollBack();
                            return redirect()->route('create-assessment', ['type' => $id_siswa])->with('alert_error', 'Gagal Diperbaharui');
                        }
                    }

                    if (!$assessment->save()) {
                        DB::rollBack();
                        return redirect()->route('create-assessment', ['type' => $id_siswa])->with('alert_error', 'Gagal Disimpan');
                    }
                }
            }
        }

        if ($reading_deposit) {
            $reading_deposit->memorization_submitted_at = Carbon::now();
            $reading_deposit->save();
        }

        if ($this->getUserPermission('create assessment')) {
            $this->systemLog(false, 'Melakukan Assessment Kepada : ' . $assessment->siswa_id . '');
            DB::commit();

            if ($status_assessment == 'RENEW') {
                return redirect()->route('create-assessment', ['type' => $request->get('id_siswa')])->with('alert_success', 'Penilaian telah berhasil diperbaharui');
            } else {
                return redirect()->route('create-assessment', ['type' => $request->get('id_siswa')])->with('alert_success', 'Berhasil Disimpan');
            }
        } else {
            DB::rollBack();
            return redirect()->route('create-assessment', ['type' => $request->get('id_siswa')])->with('alert_error', 'Gagal Disimpan');
        }
    }

    /**
     * @return void
     */
    public function getAyat(Request $request)
    {
        if ($request->ajax()) {
            $data_surah = Surah::findOrFail($request->get('id_ayat'));
            $this->systemLog(false, 'Menarik data Ayat');
            return json_encode($data_surah->total_ayat);
        }
    }

    /**
     * @return void
     */
    public function getPage(Request $request)
    {
        if ($request->ajax()) {
            $data_iqro = Iqro::findOrFail($request->get('iqro_id'));
            $this->systemLog(false, 'Menarik data Iqro');
            return json_encode($data_iqro->total_page);
        }
    }

    /**
     * @return void
     */
    public function getSurah(Request $request)
    {
        if ($request->ajax()) {

            if ($request->has('search')) {
                $data_surah = Surah::getSurah($request->get('search'));
            } else {
                $data_surah = Surah::getSurah();
            }

            $arr_data  = array();

            if ($data_surah) {
                $key = 0;

                foreach ($data_surah as $data) {
                    $arr_data[$key]['id'] = $data->id;
                    $arr_data[$key]['text'] = $data->surah_name;
                    $key++;
                }
            }

            $this->systemLog(false, 'Menarik data Surah');
            return json_encode($arr_data);
        }
    }

    public function pay(Request $request)
    {

        return view('error.unauthorized', ['active' => 'pembayaran']);
            // If the processing is successful, send a success notification
    // $request->session()->flash('success', 'Berhasil mengakses rute /pay');

    // // Redirect back to the previous page
    // return redirect()->back();

    }
}
