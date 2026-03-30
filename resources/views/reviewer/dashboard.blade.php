{{-- @extends('layout')

@section('title', 'Dashoard')

@section('content')
<div class="container-fluid py-4">
    <div class="row g-4">

        @php
            $cards = [
                [
                    'title' => 'My Indicators',
                    'count' => $reviewer->total_indicators,
                    'bg' => 'linear-gradient(45deg, #ff9a9e, #fad0c4)',
                    'color' => '#333',
                    'icon'  => '📊',
                ],
                [
                    'title' => 'Approved Indicators',
                    'count' => $reviewer->approve_count,
                    'bg' => 'linear-gradient(45deg, #a8e063, #56ab2f)',
                    'color' => '#fff',
                    'icon'  => '✔️',
                ],
                [
                    'title' => 'Rejected Indicators',
                    'count' => $reviewer->reject_count,
                    'bg' => 'linear-gradient(45deg, #f85032, #e73827)', // تدرج أحمر يناسب الرفض
                    'color' => '#fff',
                    'icon'  => '❌', // أيقونة تعبر عن الرفض
                ],
                [
                    'title' => 'Indicators Under Review',
                    'count' => $reviewer->under_review_count,
                    'bg' => 'linear-gradient(45deg, #00c6ff, #0072ff)',
                    'color' => '#fff',
                    'icon'  => '📝',
                ],
            ];
        @endphp

        @foreach ($cards as $card)
        <div class="col-xl-3 col-md-6 col-sm-12 mb-4">
            <div class="card shadow-sm h-100 mb-4"
                 style="background: {{ $card['bg'] }};
                        color: {{ $card['color'] }};
                        border-radius: 12px;">
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 20px;">
                    <div style="width:100%">
                        <h5 style="margin: 0 auto; font-size:16px; font-weight: 600;text-align: center; width: 100%;">
                            {{ $card['title'] }}
                        </h5>

                        <!-- الرقم المتحرك -->
                        <h2 class="counter"
                            data-count="{{ $card['count'] }}"
                            style="margin: 5px 0 0 0; font-size: 2.2rem;">
                            0
                        </h2>
                    </div>

                    <div style="font-size: 3rem; opacity: 0.4;">
                        {{ $card['icon'] }}
                    </div>
                </div>
            </div>
            <br />
        </div>
        @endforeach

    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.counter');

    counters.forEach(counter => {
        const target = +counter.getAttribute('data-count');
        let current = 0;

        const duration = 1200; // مدة الحركة (ms)
        const stepTime = 20;
        const increment = Math.max(1, Math.ceil(target / (duration / stepTime)));

        const updateCounter = () => {
            current += increment;
            if (current >= target) {
                counter.innerText = target;
            } else {
                counter.innerText = current;
                setTimeout(updateCounter, stepTime);
            }
        };

        updateCounter();
    });
});
</script>


@endsection --}}

@extends('layout')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid py-4">
    <br>

    <!-- HEADER -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;">
        <h3 style="font-weight:700;color:#0a2540;">📊 Dashboard Overview</h3>
    </div>

    <!-- CARDS -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;">

        @php
            $cards = [
                ['title'=>'All Indicators','count'=>$reviewer->total_indicators,'color'=>'#0a2540','icon'=>'📌','url'=>'reviewer/indicator/list'],
                ['title'=>'Approved Indicator','count'=>$reviewer->approve_count,'color'=>'#198754','icon'=>'✔✔','url'=>'reviewer/approved_indicator/list'],
                ['title'=>'Rejected Indicator','count'=>$reviewer->reject_count,'color'=>'#e73827','icon'=>'❌','url'=>'reviewer/rejected_indicator/list'],
                ['title'=>'Under Review Indicator','count'=>$reviewer->under_review_count,'color'=>'#0dcaf0','icon'=>'📝','url'=>'reviewer/indicator_under_review/list'],
                ['title'=>'Not Started','count'=>$reviewer->not_started,'color'=>'#6c757d','icon'=>'⏸️','url'=>'reviewer/indicator_not_started/list'],
                ['title'=>'Expired','count'=>$reviewer->expired_count,'color'=>'#dc3545','icon'=>'⛔','url'=>'reviewer/indicator_expired/list'],
                ['title'=>'Due in 36h','count'=>$reviewer->due_soon_count,'color'=>'#fd7e14','icon'=>'⏰','url'=>'reviewer/indicator_deadline/list'],
            ];
        @endphp

        @foreach($cards as $card)
        <a href ="{{ url($card['url']) }}" style="text-decoration: none" >
        <div style="
            background:#fff;
            padding:22px;
            border-radius:16px;
            box-shadow:0 8px 24px rgba(0,0,0,.08);
            position:relative;
            overflow:hidden;
        ">

            <!-- ICON -->
            <div style="
                position:absolute;
                right:18px;
                top:18px;
                font-size:32px;
                color:{{ $card['color'] }};
            ">
                {{ $card['icon'] }}
            </div>

            <h6 style="margin:0;color:#666;font-weight:600;">
                {{ $card['title'] }}
            </h6>

            <h2 class="counter"
                data-count="{{ $card['count'] }}"
                style="margin:10px 0;font-size:32px;color:{{ $card['color'] }};">
                0
            </h2>

            <!-- SIMPLE PROGRESS -->
            @php
                $percent = $reviewer->total_indicators
                    ? ($card['count'] / $reviewer->total_indicators) * 100
                    : 0;
            @endphp

            <div style="height:6px;background:#e9ecef;border-radius:10px;overflow:hidden;">
                <div style="
                    width:{{ $percent }}%;
                    background:{{ $card['color'] }};
                    height:100%;
                    border-radius:10px;
                "></div>
            </div>

        </div>
        </a>
        @endforeach

    </div>

</div>

<!-- COUNTER SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.counter').forEach(counter => {
        const target = +counter.dataset.count;
        let current = 0;
        const step = Math.max(1, target / 40);

        const update = () => {
            current += step;
            if (current >= target) {
                counter.innerText = target;
            } else {
                counter.innerText = Math.floor(current);
                requestAnimationFrame(update);
            }
        };
        update();
    });
});
</script>

@endsection
