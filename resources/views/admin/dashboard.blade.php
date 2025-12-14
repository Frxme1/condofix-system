@extends('layout')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://unpkg.com/lucide@latest"></script>

<div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-7xl mx-auto">
        
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Maintenance Dashboard</h1>
            <p class="text-gray-600">ภาพรวมการดำเนินงานและสถิติแบบ Real-time</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-2">แจ้งซ่อมทั้งหมด</p>
                        <p class="text-3xl font-bold text-blue-600 mb-1">{{ number_format($stats['total']) }}</p>
                        <p class="text-gray-400 text-xs">6 เดือนย้อนหลัง</p>
                    </div>
                    <div class="text-blue-600 bg-blue-50 p-4 rounded-full">
                        <i data-lucide="trending-up" class="w-8 h-8"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-2">เวลาเฉลี่ยในการซ่อม</p>
                        <p class="text-3xl font-bold text-blue-500 mb-1">{{ $stats['avgTime'] }} ชม.</p>
                        <p class="text-gray-400 text-xs">อยู่ในเกณฑ์ SLA</p>
                    </div>
                    <div class="text-blue-500 bg-blue-50 p-4 rounded-full">
                        <i data-lucide="clock" class="w-8 h-8"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-2">อัตราความสำเร็จ</p>
                        <p class="text-3xl font-bold text-green-600 mb-1">{{ $stats['completion'] }}%</p>
                        <p class="text-gray-400 text-xs">↑ 2.3% จากเดือนก่อน</p>
                    </div>
                    <div class="text-green-600 bg-green-50 p-4 rounded-full">
                        <i data-lucide="check-circle" class="w-8 h-8"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium mb-2">งานค้าง (Pending)</p>
                        <p class="text-3xl font-bold text-orange-600 mb-1">{{ $stats['pending'] }}</p>
                        <p class="text-gray-400 text-xs">รอช่างรับงาน</p>
                    </div>
                    <div class="text-orange-600 bg-orange-50 p-4 rounded-full">
                        <i data-lucide="alert-circle" class="w-8 h-8"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
                <h2 className="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <span class="flex items-center gap-2 text-xl font-bold text-gray-800 mb-4">
                        <i data-lucide="calendar" class="text-blue-600"></i> แนวโน้มรายเดือน
                    </span>
                </h2>
                <div id="monthlyChart"></div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
                <h2 class="text-xl font-bold text-gray-800 mb-4">สัดส่วนประเภทงานซ่อม</h2>
                <div id="categoryChart" class="flex justify-center"></div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">รายการแจ้งซ่อมล่าสุด</h2>
                <a href="{{ route('tickets.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                    ดูทั้งหมด
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2 border-gray-200">
                            <th class="text-left p-3 text-sm font-semibold text-gray-600">ID</th>
                            <th class="text-left p-3 text-sm font-semibold text-gray-600">ประเภท</th>
                            <th class="text-left p-3 text-sm font-semibold text-gray-600">ความด่วน</th>
                            <th class="text-left p-3 text-sm font-semibold text-gray-600">สถานะ</th>
                            <th class="text-left p-3 text-sm font-semibold text-gray-600">ช่างผู้รับผิดชอบ</th>
                            <th class="text-left p-3 text-sm font-semibold text-gray-600">วันที่แจ้ง</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestTickets as $ticket)
                        <tr class="border-b border-gray-100 hover:bg-blue-50 transition-colors duration-200 cursor-pointer">
                            <td class="p-3 text-sm font-medium text-gray-800">#{{ $ticket->id }}</td>
                            <td class="p-3 text-sm text-gray-600">{{ $ticket->category->name }}</td>
                            <td class="p-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium 
                                    @if($ticket->priority == 'critical' || $ticket->priority == 'high') bg-red-100 text-red-700
                                    @elseif($ticket->priority == 'medium') bg-yellow-100 text-yellow-700
                                    @else bg-green-100 text-green-700 @endif">
                                    {{ ucfirst($ticket->priority) }}
                                </span>
                            </td>
                            <td class="p-3">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    @if($ticket->status == 'closed') bg-green-100 text-green-700
                                    @elseif($ticket->status == 'pending') bg-gray-100 text-gray-700
                                    @else bg-blue-100 text-blue-700 @endif">
                                    {{ ucfirst($ticket->status) }}
                                </span>
                            </td>
                            <td class="p-3 text-sm text-gray-600">{{ $ticket->technician->name ?? '-' }}</td>
                            <td class="p-3 text-sm text-gray-600">{{ $ticket->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
    // 1. สร้างไอคอน Lucide
    lucide.createIcons();

    // 2. กราฟแท่ง (Monthly)
    var monthlyOptions = {
        series: [{
            name: 'แจ้งซ่อม',
            data: @json(array_column($monthlyData, 'requests'))
        }, {
            name: 'เสร็จสิ้น',
            data: @json(array_column($monthlyData, 'completed'))
        }],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: { show: false },
            fontFamily: 'Sarabun, sans-serif'
        },
        colors: ['#3b82f6', '#10b981'],
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                borderRadius: 4
            },
        },
        dataLabels: { enabled: false },
        stroke: { show: true, width: 2, colors: ['transparent'] },
        xaxis: {
            categories: @json(array_column($monthlyData, 'month')),
        },
        fill: { opacity: 1 },
        tooltip: {
            y: { formatter: function (val) { return val + " รายการ" } }
        }
    };
    new ApexCharts(document.querySelector("#monthlyChart"), monthlyOptions).render();

    // 3. กราฟวงกลม (Categories)
    var categoryOptions = {
        // ดึงค่า value จาก Controller
        series: @json($categoryData->pluck('value')), 
        // ดึงค่า name จาก Controller
        labels: @json($categoryData->pluck('name')),
        
        chart: {
            type: 'donut',
            height: 350,
            fontFamily: 'Sarabun, sans-serif'
        },
        colors: ['#3b82f6', '#60a5fa', '#93c5fd', '#1e40af', '#6b7280'],
        plotOptions: {
            pie: { donut: { size: '65%' } }
        },
        legend: { position: 'bottom' },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: { width: 300 },
                legend: { position: 'bottom' }
            }
        }]
    };
    new ApexCharts(document.querySelector("#categoryChart"), categoryOptions).render();
</script>
@endsection