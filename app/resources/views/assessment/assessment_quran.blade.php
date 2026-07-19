<?php
    use Yajra\Datatables\Datatables;
    use App\Model\User\User;

    // get user auth
    $user = Auth::user();
?>
@extends('master')

@section('title', '')

@section('content')

@if(Session::has('alert_success'))
  @component('components.alert')
        @slot('class')
            success
        @endslot
        @slot('title')
            Terimakasih
        @endslot
        @slot('message')
            {{ session('alert_success') }}
        @endslot
  @endcomponent
@elseif(Session::has('alert_error'))
  @component('components.alert')
        @slot('class')
            error
        @endslot
        @slot('title')
            Cek Kembali
        @endslot
        @slot('message')
            {{ session('alert_error') }}
        @endslot
  @endcomponent
@endif
@if(Auth::user()->account_type != User::ACCOUNT_TYPE_PARENT)

  {{-- ========== ZIYADAH: TAHAP 1 — SETORAN BACAAN ========== --}}
  @if($is_ziyadah && !$pending_reading)
  <form method="post" action="{{ route('store-ziyadah-reading') }}">
    @csrf
    <input type="hidden" name="id_siswa" value="{{ $data_siswa->id }}">

    <div class="alert alert-info">
      <strong>Tahap 1 — Setoran Bacaan.</strong>
      Catat rentang bacaan terlebih dahulu, lalu lanjutkan ke setoran hafalan.
    </div>

    <div class="form-group">
      <label>Nama Santri / Siswa</label>
      <input type="text" class="form-control" value="{{ $data_siswa->siswa_name }}" disabled>
    </div>

    <div class="row">
      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Dari Surat</label>
        <select class="js-example-basic-single form-control" name="surah_begin_id" id="surah_begin_id" style="width: 100%;">
          <option></option>
        </select>
      </div>

      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Ayat Berapa</label>
        <input class="form-control" id="ayat_begin" name="ayat_begin">
      </div>
    </div>

    <div class="row">
      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Sampai Surat</label>
        <select class="js-example-basic-single form-control" name="surah_end_id" id="surah_end_id" style="width: 100%;">
          <option></option>
        </select>
      </div>

      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Sampai Ayat Berapa</label>
        <input class="form-control" id="ayat_end" name="ayat_end">
      </div>
    </div>

    <div class="form-group" style="padding-top: 20px; padding-bottom: 20px">
      <button type="submit" class="btn btn-info">SIMPAN SETORAN BACAAN</button>
    </div>
  </form>
  @endif

  <div class="alert alert-info">
    <strong>Total Hafalan: {{ $total_ayat }} ayat</strong>
  </div>

  {{-- ========== ZIYADAH: TAHAP 2 — SETORAN HAFALAN ========== --}}
  @if($is_ziyadah && $pending_reading)
  <form method="post" action="{{ route('do-assessment') }}">
    @csrf
    <input type="hidden" name="id_siswa" value="{{ $data_siswa->id }}">
    <input type="hidden" name="reading_deposit_id" value="{{ $pending_reading->id }}">

    <div class="alert alert-success">
      <strong>Tahap 2 — Setoran Hafalan.</strong>
      Bacaan: Surat {{ $pending_reading->surah_begin_id }} ayat {{ $pending_reading->ayat_begin }}
      s/d Surat {{ $pending_reading->surah_end_id }} ayat {{ $pending_reading->ayat_end }}.
    </div>

    <div class="form-group">
      <label>Nama Santri / Siswa</label>
      <input type="text" class="form-control" value="{{ $data_siswa->siswa_name }}" disabled>
    </div>

    <div class="row">
      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Surat Awal</label>
        <select class="js-example-basic-single form-control" name="surah_begin_id" id="surah_begin_id" style="width: 100%;">
          <option></option>
        </select>
      </div>

      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Ayat Awal</label>
        <input class="form-control" id="ayat_begin" name="ayat_begin">
      </div>
    </div>

    <div class="row">
      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Surat Akhir</label>
        <select class="js-example-basic-single form-control" name="surah_end_id" id="surah_end_id" style="width: 100%;">
          <option></option>
        </select>
      </div>

      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Ayat Akhir</label>
        <input class="form-control" id="ayat_end" name="ayat_end">
      </div>
    </div>

    <div class="form-group">
      <label>Total Hafalan</label>
      <input type="text" class="form-control" name="note">
      @if ($errors->has('note'))
        <div class="error">
          <p style="color: red"><span>&#42;</span> {{ $errors->first('note') }}</p>
        </div>
      @endif
    </div>

    <div class="form-group" id="submit_yes" style="padding-top: 20px; padding-bottom: 20px">
      <button type="submit" class="btn btn-info" value="text 1">VALIDASI SELESAI</button>
    </div>
  </form>
  @endif

  {{-- ========== MUTQIN: SETORAN HAFALAN LANGSUNG ========== --}}
  {{-- ========== MUTQIN: SETORAN HAFALAN LANGSUNG ========== --}}
  @if(!$is_ziyadah)
  <form method="post" action="{{ route('do-assessment') }}">
    @csrf
    <input type="hidden" name="id_siswa" value="{{ $data_siswa->id }}">

    <div class="form-group">
      <label>Nama Santri / Siswa</label>
      <input type="text" class="form-control" value="{{ $data_siswa->siswa_name }}" disabled>
    </div>

    <div class="row">
      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Surat Awal</label>
        <select class="js-example-basic-single form-control" name="surah_begin_id" id="surah_begin_id" style="width: 100%;">
          <option></option>
        </select>
      </div>

      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Ayat Awal</label>
        <input class="form-control" id="ayat_begin" name="ayat_begin">
      </div>
    </div>

    <div class="row">
      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Surat Akhir</label>
        <select class="js-example-basic-single form-control" name="surah_end_id" id="surah_end_id" style="width: 100%;">
          <option></option>
        </select>
      </div>

      <div class="form-group col-md-6" style="padding-left: 0px">
        <label>Ayat Akhir</label>
        <input class="form-control" id="ayat_end" name="ayat_end">
      </div>
    </div>

    <div class="form-group">
      <label>Total Hafalan</label>
      <input type="text" class="form-control" name="note">
      @if ($errors->has('note'))
        <div class="error">
          <p style="color: red"><span>&#42;</span> {{ $errors->first('note') }}</p>
        </div>
      @endif
    </div>

    <div class="form-group" id="submit_yes" style="padding-top: 20px; padding-bottom: 20px">
      <button type="submit" class="btn btn-info" value="text 1">VALIDASI SELESAI</button>
    </div>
  </form>
  @endif

@endif

<hr>

<div class="table-responsive">
<table class="table table-bordered data-table display nowrap" style="width:100%">
  <thead>
      <tr>
          <th width="30%">Surat </th>
          <th width="20%">Range Ayat </th>
          <th width="20%">Total Hafalan </th>
          <th width="50%">Tanggal </th>
      </tr>
  </thead>
  <tbody>
  </tbody>
</table>
</div>
<br>
{{-- <div class="table-responsive">
    <table class="table table-bordered table display nowrap " style="width:100%">
        <thead>
            <tr>
                <th width="20%">Tanggal </th>
                <th width="30%">Nama</th>
                <th width="20%">Kehadiran</th>
                <th width="50%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absen as $item)
            <tr>
                <td>{{ $item->date }}</td>
                <td>{{ $data_siswa->siswa_name }}</td>
                <td>{{ $Attendance->where('id', $item->attendance)->pluck('name')->first() }}</td>
                <td>{{ $item->ket }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div> --}}


@endsection

@push('scripts')

<script type="text/javascript">

  var id_ayat;
  var total_ayat;
  var id_siswa = '{{ $data_siswa->id }}';
  var last_progress = @json($last_progress);
  var pending_reading = @json($pending_reading);
  var is_ziyadah = {{ $is_ziyadah ? 'true' : 'false' }};
  var all_surahs = @json($all_surahs);
  var table;

  $(function () {

    var url = '{{ route("create-assessment", ":id") }}';
    url = url.replace(':id', id_siswa);

    table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        bFilter: false,
        bInfo: false,
        responsive: true,
        "aaSorting": [[ 3, "desc" ]],
        ajax: url,
        columns: [
            {data: 'assessment', name: 'assessment'},
            {data: 'range', name: 'range'},
            {data: 'note', name: 'note'},
            {data: 'date', name: 'date'},
        ]
    });
  });

  $(document).ready(function() {

    function initSelect2(selector) {
      $(selector).select2({
        allowClear: true,
        ajax: {
          url: base_url + '/assessment/get-surah',
          dataType: 'json',
          data: function(params) {
              return {
                search: params.term
              }
          },
          processResults: function (data, page) {
              return {
                results: data
              };
          }
        }
      });
    }

    initSelect2('#surah_begin_id');
    initSelect2('#surah_end_id');

    // Auto-fill Surat & Ayat awal berdasarkan konteks
    if (is_ziyadah) {
      if (pending_reading) {
        // Ziyadah tahap 2 (hafalan): auto-fill dari deposit bacaan yang menunggu
        var map = {};
        for (var i = 0; i < all_surahs.length; i++) {
          map[all_surahs[i].id] = all_surahs[i].surah_name;
        }

        var name_begin = map[pending_reading.surah_begin_id] || '';
        var name_end   = map[pending_reading.surah_end_id]   || '';

        if (name_begin) {
          $('#surah_begin_id').append(new Option(name_begin, pending_reading.surah_begin_id, true, true)).trigger('change');
        }
        if (name_end) {
          $('#surah_end_id').append(new Option(name_end, pending_reading.surah_end_id, true, true)).trigger('change');
        }

        $('#ayat_begin').val(pending_reading.ayat_begin);
        $('#ayat_end').val(pending_reading.ayat_end);
      } else if (last_progress) {
        // Ziyadah tahap 1 (bacaan): auto-fill dari ayat terakhir setoran bacaan sebelumnya
        var map = {};
        for (var i = 0; i < all_surahs.length; i++) {
          map[all_surahs[i].id] = all_surahs[i].surah_name;
        }
        var name = map[last_progress.surah_id] || '';
        if (name) {
          $('#surah_begin_id').append(new Option(name, last_progress.surah_id, true, true)).trigger('change');
          $('#surah_end_id').append(new Option(name, last_progress.surah_id, true, true)).trigger('change');
        }
        $('#ayat_begin').val(last_progress.ayat);
        $('#ayat_end').val(last_progress.ayat);
      }
    } else if (last_progress) {
      // Mutqin: auto-fill dari ayat terakhir setoran hafalan
      var map = {};
      for (var i = 0; i < all_surahs.length; i++) {
        map[all_surahs[i].id] = all_surahs[i].surah_name;
      }
      var name = map[last_progress.surah_id] || '';
      if (name) {
        $('#surah_begin_id').append(new Option(name, last_progress.surah_id, true, true)).trigger('change');
        $('#surah_end_id').append(new Option(name, last_progress.surah_id, true, true)).trigger('change');
      }
      $('#ayat_begin').val(last_progress.ayat);
      $('#ayat_end').val(last_progress.ayat);
    }

    $("#surah_begin_id").change(function() {
      id_ayat = $(this).val();
      if (!id_ayat) return;
        $.ajax({
        type:'GET',
        url: base_url + '/assessment/get-total-ayat',
        data:{
              id_ayat:id_ayat,
              "_token": "{{ csrf_token() }}",
        },
       success:function(data) {
         total_ayat = data;
       },
       error: function(error) {
          console.log('Gagal memuat total ayat');
        }
      });
    });

  });

</script>

@endpush
