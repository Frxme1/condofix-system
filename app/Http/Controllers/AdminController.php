<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon; // เรียกใช้ตัวจัดการเวลา

class AdminController extends Controller
{
    public function index()
    {
        // --- 1. การ์ดสถิติ (Stats Cards) ---
        $totalTickets = Ticket::count();
        $pendingTickets = Ticket::whereIn('status', ['pending', 'assigned'])->count();
        $closedTickets = Ticket::where('status', 'closed')->count();

        // คำนวณ % ความสำเร็จ (ป้องกันการหารด้วย 0)
        $completionRate = $totalTickets > 0 ? number_format(($closedTickets / $totalTickets) * 100, 1) : 0;

        // คำนวณเวลาเฉลี่ย (Average Time) เฉพาะงานที่ปิดแล้ว
        // (หาผลต่างเวลา created_at กับ updated_at เป็นชั่วโมง)
        $avgTimeRaw = Ticket::where('status', 'closed')->get()->map(function ($ticket) {
            return $ticket->created_at->diffInHours($ticket->updated_at);
        })->avg();
        $avgTime = $avgTimeRaw ? number_format($avgTimeRaw, 1) : 0;

        $stats = [
            'total' => $totalTickets,
            'avgTime' => $avgTime,
            'completion' => $completionRate,
            'pending' => $pendingTickets
        ];

        // --- 2. กราฟรายเดือน (Monthly Trends) ย้อนหลัง 6 เดือน ---
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->translatedFormat('M'); // ชื่อเดือนแบบย่อ (เช่น ม.ค.)
            
            // นับงานแจ้งซ่อมในเดือนนั้น
            $requests = Ticket::whereYear('created_at', $date->year)
                            ->whereMonth('created_at', $date->month)
                            ->count();
            
            // นับงานที่เสร็จในเดือนนั้น
            $completed = Ticket::whereYear('created_at', $date->year)
                            ->whereMonth('created_at', $date->month)
                            ->where('status', 'closed')
                            ->count();

            $monthlyData[] = [
                'month' => $monthName,
                'requests' => $requests,
                'completed' => $completed
            ];
        }

        // --- 3. กราฟวงกลม (Categories) ---
        // ดึงหมวดหมู่พร้อมนับจำนวนใบงานที่เกี่ยวข้อง
        $categoryData = Category::withCount('tickets')->get()->map(function ($cat) {
            return [
                'name' => $cat->name,
                'value' => $cat->tickets_count
            ];
        });

        // --- 4. ตารางงานล่าสุด ---
        $latestTickets = Ticket::with(['requester', 'technician', 'category'])
            ->orderBy('created_at', 'desc')
            ->limit(7)
            ->get();

        return view('admin.dashboard', compact('stats', 'monthlyData', 'categoryData', 'latestTickets'));
    }
}