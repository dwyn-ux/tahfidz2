<?php

namespace App\Http\Requests\Assessment;

use Illuminate\Foundation\Http\FormRequest;

use App\Model\Siswa\Siswa;

class AssessmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $memorization_type = Siswa::findOrFail($this->request->get('id_siswa'))->memorization_type;

        $rules = [
            'id_siswa'       => 'required|integer|exists:tbl_siswa,id',
            'surah_begin_id' => 'required|integer|exists:tbl_surah,id',
            'ayat_begin'     => 'required|integer|min:1',
            'surah_end_id'   => 'required|integer|exists:tbl_surah,id',
            'ayat_end'       => 'required|integer|min:1',
            'note'           => 'nullable|string',
        ];

        if ($memorization_type == Siswa::TYPE_ZIYADAH) {
            $rules['reading_deposit_id'] = 'required|integer|exists:tbl_ziyadah_reading_deposits,id';
        }

        return $rules;
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            
        ];
    }
}
