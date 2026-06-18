@extends('admin.layouts.main')

@section('container')
    {{-- <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
        <h1 class="h2">Upcoming Agendas</h1>
    </div> --}}
<div>
    @php
        // temzoon pengaturan
        date_default_timezone_set('Asia/Jakarta');
        // melakukan priview bulan ini dan bulan depan
        if (isset($_GET['ym'])) {
            $ym = $_GET['ym'];
        } else {
            $ym = date('Y-m');
        }
        // cek format
        $timestamp = strtotime($ym, '-01');
        if ($timestamp === false) {
            $timestamp = time();
        }
        // hari ini
        $today = date('Y-m-d', time());
        $year = date('Y', $timestamp);
        $month = date('F', $timestamp);
        $html_title = date('Y / n', $timestamp);
        //buat prev & next month link ... mktime(hour, minut, second, month, day, year)
        $prev = date('Y-m', mktime(0, 0, 0, date('m', $timestamp) - 1, 1, date('Y', $timestamp)));
        $next = date('Y-m', mktime(0, 0, 0, date('m', $timestamp) + 1, 1, date('Y', $timestamp)));
        // number of days in the month
        $day_count = date('t', $timestamp);
        // 0:minggu, 1: senin 2: selasa
        $str = date('w', mktime(0, 0, 0, date('m', $timestamp), 1, date('Y', $timestamp)));
        //buat calender
        $weeks = [];
        $week = '';
        $warday = false;

        // add empty cell
        $str = (int) $str;
        $day_count = (int) $day_count;
        $week .= str_repeat('<td></td>', $str);
        for ($day = 1; $day <= $day_count; $day++, $str++) {
            $date = $ym . '-' . $day;
            if ($today == $date) {
                $week .= '<td class="text-bg-secondary fw-bold">' . $day;
                foreach ($dates as $agenda) {
                $agenday = date('Y-m-j', strtotime($agenda->date));
                    if ($date == $agenday) {
                        $warday = true;
                    }
                }
            } else {
                $stop = false;
                foreach ($dates as $agenda) {
                $agenday = date('Y-m-j', strtotime($agenda->date));
                    if ($date == $agenday) {
                        $week .= '<td class="fw-bold bg-warning">' . $day;
                        $stop = true;
                    }
                }
                if ($stop != true) {
                    $week .= '<td>' . $day;
                }
            }
            $week .= '</td>';
            // end of the week or end of the month
            if ($str % 7 == 6 || $day == $day_count) {
                if ($day == $day_count) {
                    // add empty cell
                    $week .= str_repeat('<td></td>', 6 - ($str % 7));
                }
                $weeks[] = '<tr>' . $week . '</tr>';
                // prepare for new week
                $week = '';
            }
        }
        
    @endphp
    {{-- <hr> --}}
    
</div>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom col-lg-8">
    <h1 class="h2">Upcoming Agendas</h1>
</div>
    @if ($warday == true)
    <div class="alert alert-warning col-lg-8" role="alert">
      <p>Today Agendas:</p>
      @foreach ($dates as $date)
          @if ($date->date == $today)
            <li>{{ $date->name }}</li>  
          @endif
      @endforeach
    </div>
    @endif
    @if (session()->has('success'))
    <div class="alert alert-success col-lg-8" role="alert">
      {{ session('success') }}
    </div>
    @endif

    <div class="table-responsive col-lg-8">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th scope="col">No</th>
              <th scope="col">Date</th>
              <th scope="col">Name</th>
              <th scope="col">Category</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            @php $no = 1; @endphp
            
            @foreach ($dates as $date)
            @if ($date->date > $today)
            <tr>
                <td>{{ $no }}</td>
                <td>{{ date('d, M Y', strtotime($date->date)) }}</td>
                <td>{{ $date->name }}</td>
                <td>{{ $date->category->name }}</td>
                <td>
                    {{-- <a href="/admin/teams/{{ $team->id }}" class="badge bg-info"><span data-feather="eye"></span></a> --}}
                    <a href="/admin/dates/{{ $date->id }}/edit" class="badge bg-warning"><span data-feather="edit"></span></a>
                    <form action="/admin/dates/{{ $date->id }}" method="post" class="d-inline">
                      @method('delete')
                      @csrf
                      <button class="badge bg-danger border-0" onclick="return confirm('Are you sure delete agenda by name {{ $date->name }}? ')"><span data-feather="trash"></span></button>
                    </form>
                </td>
            </tr>
            @endif
            @php $no = $no+1; @endphp

            @endforeach
          </tbody>
        </table>
      </div>
      <a href="/admin/dates/create" class="btn btn-primary me-2"><span data-feather="plus" class="mb-1"></span> Add New Agenda</a>
      <div class="mb-5"></div>

      <div  class="col-lg-8">
        <h3 class="text-center">
            <a href="?ym={{ $prev }}" class="btn">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-left-fill" viewBox="0 0 16 16">
                  <path d="m3.86 8.753 5.482 4.796c.646.566 1.658.106 1.658-.753V3.204a1 1 0 0 0-1.659-.753l-5.48 4.796a1 1 0 0 0 0 1.506z"/>
              </svg>
            </a>
                {{ $year }} / {{ $month }}
            <a href="?ym={{ $next }}" class="btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-caret-right-fill" viewBox="0 0 16 16">
                    <path d="m12.14 8.753-5.482 4.796c-.646.566-1.658.106-1.658-.753V3.204a1 1 0 0 1 1.659-.753l5.48 4.796a1 1 0 0 1 0 1.506z"/>
                </svg>
            </a>
             
              <table class="table table-light table-bordered">
                  <thead>
                      <tr>
                          <th>Sun</th>
                          <th>Mon</th>
                          <th>Tue</th>
                          <th>Wed</th>
                          <th>Thu</th>
                          <th>Fri</th>
                          <th>Sat</th>
                      </tr>
                  </thead>
                  <tbody>
                      @php
                          foreach ($weeks as $week) {
                              echo $week;
                          }
                      @endphp
                  </tbody>
              </table>
          </h3>
      </div>
@endsection