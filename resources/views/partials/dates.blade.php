<div class="bg-light">
    <h2 class="text-center">DATES</h2>

    {{-- @foreach ($agendas as $agenda)
        @php
        $agenday = date('Y-m-j', strtotime($agenda->date));
        @endphp
    @endforeach --}}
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
        $today = date('Y-m-j', time());
        $year = date('Y', $timestamp);
        $month = date('F', $timestamp);
        $yearmonth = date('Y-m', $timestamp);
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
        // add empty cell
        $str = (int) $str;
        $day_count = (int) $day_count;
        $week .= str_repeat('<td></td>', $str);
        for ($day = 1; $day <= $day_count; $day++, $str++) {
            

            $date = $ym . '-' . $day;
            if ($today == $date) {
                $week .= '<td class="text-bg-secondary fw-bold">' . $day;
            } else {
               
                // date bold
                $stop = false;
                foreach ($agendas as $agenda) {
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
        $agendadate = '';
        $lastagenda = '';
    @endphp

    <p class="text-center">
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
        <table class="table">
            <thead>
                <tr>
                    <th>S</th>
                    <th>M</th>
                    <th>T</th>
                    <th>W</th>
                    <th>T</th>
                    <th>F</th>
                    <th>S</th>
                </tr>
                {{-- <script type="text/javascript">
                    var variableToSend = 'foo';
                    $.post('partials\dates.blade.php', {variable: variableToSend});
                </script>
                @php
                $variable = $_POST['variable'];
                if ($variable = 'foo') {
                    echo '<tr>
                            <th>S</th>
                            <th>M</th>
                            <th>T</th>
                            <th>W</th>
                            <th>T</th>
                            <th>F</th>
                            <th>S</th>
                        </tr>';
                }
                @endphp --}}
                {{-- <script>
                    if( window.innerWidth > 585 ) {
                        $ww = ''
                    } else {
                        let text = 
                        "<tr>"+
                            "<th>S</th>"+
                            "<th>M</th>"+
                            "<th>T</th>"+
                            "<th>W</th>"+
                            "<th>T</th>"+
                            "<th>F</th>"+
                            "<th>S</th>"+
                        "</tr>";
                    }
                </script> --}}

            </thead>
            <tbody class="text-center dates">
                @php
                    foreach ($weeks as $week) {
                        echo $week;
                    }
                @endphp
            </tbody>
        </table>
    </p>

    {{-- show agendas --}}
    {{-- <div class="container">
        <p class="text-center fw-bold">
            Week at a Glance
        </p>
       
        @if (count($agendas) == 0)
            <p class="text-center">
            <small>No Agenda This Month.</small>    
            </p>
            {{-- @php
                echo 'No Agenda This Month.';
            @endphp --
        @else
            @foreach ($agendas as $agenda)
                @php
                    $agendatoday = date('Y-m', strtotime($agenda->date));
                    $dayagenda = date('d F', strtotime($agenda->date));
                    if ($agendatoday == $yearmonth) {
                        
                        if ($agenda->date == $agendadate) {
                            echo '<li>';
                        } else {
                            echo $dayagenda.'<li>';
                        }
                        echo $agenda->name.'</li>';
                        $lastagenda = $agenda->date;
                        
                    } else {
                        echo '<p class="text-center">
                            <small>No Agenda This Month.</small>    
                            </p>';
                    }
                    
                    $agendadate = $agenda->date;
                @endphp
            @endforeach
        @endif

    </div> --}}

    <hr>
</div>
