@if (empty($salesTrends['data']))
    <div class="text-center py-5">
        <img src="{{ asset('images/empty.gif') }}" alt="No data" class="mb-3" style="width: 100px;">
        <p class="m-0 text-muted fs-6">No sales trend data yet.</p>
    </div>
@else
    <div class="mb-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
            <h6 class="fw-bold mb-0">Product Sales Trends</h6>
            <form method="GET" id="salesTrendsFilterForm">
                <select name="mode" class="form-select form-select-sm" style="width:120px;"
                    onchange="document.getElementById('salesTrendsFilterForm').submit()">
                    <option value="daily" {{ request('mode','daily') === 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="monthly" {{ request('mode') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="yearly" {{ request('mode') === 'yearly' ? 'selected' : '' }}>Yearly</option>
                </select>        
            </form>
        </div>
        <div class="card-body p-3">
            <div id="salesTrendsApex" style="height: 300px;"></div>
        </div>
    </div>
@endif

@php
    $labels = $salesTrends['labels'] ?? [];
    $data = $salesTrends['data'] ?? [];
@endphp
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var options = {
        chart: {
            type: 'area',
            height: 300,
            toolbar: { show: false },
            zoom: { enabled: false },
            animations: { enabled: true, easing: 'easeinout', speed: 800 }
        },
        series: [{
            name: 'Sales',
            data: @json($data)
        }],
        xaxis: {
            categories: @json($labels),
            labels: { style: { colors: '#6c757d', fontSize: '12px' } },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                formatter: function(val) { return '₱' + new Intl.NumberFormat().format(val); },
                style: { colors: '#6c757d', fontSize: '12px' }
            },
            min: 0
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'light',
                type: 'vertical',
                shadeIntensity: 0.5,
                gradientToColors: ['rgba(54,162,235,0.05)'],
                opacityFrom: 0.4,
                opacityTo: 0.05
            }
        },
        markers: {
            size: 4,
            colors: ['#36A2EB'],
            strokeColors: '#fff',
            strokeWidth: 2,
            hover: { size: 6 }
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function(val) { return '₱' + new Intl.NumberFormat().format(val); }
            }
        },
        grid: {
            borderColor: '#e0e0e0',
            row: { colors: ['transparent'], opacity: 0.5 }
        }
    };

    var chart = new ApexCharts(document.querySelector("#salesTrendsApex"), options);
    chart.render();
});
</script>
