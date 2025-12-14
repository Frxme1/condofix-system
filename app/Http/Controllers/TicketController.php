<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // เรียกใช้ Auth เพื่อหาว่าใคร Login อยู่

class TicketController extends Controller
{
    // 1. เปิดหน้าฟอร์มแจ้งซ่อม
    public function create()
    {
        // ดึงหมวดหมู่ทั้งหมดไปแสดงใน Dropdown (เช่น ประปา, ไฟฟ้า)
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    // 2. รับข้อมูลจากฟอร์ม แล้วบันทึก (Logic หลัก)
    public function store(Request $request)
    {
        // A. ตรวจสอบความถูกต้องของข้อมูล (Validation)
        $request->validate([
            'title' => 'required|max:255', // ห้ามว่าง
            'category_id' => 'required|exists:categories,id', // ต้องมีในตารางหมวดหมู่
            'priority' => 'required|in:critical,high,medium,low',
            'description' => 'required',
            'image' => 'nullable|image|max:2048', // เป็นรูปภาพเท่านั้น, ไม่เกิน 2MB
        ]);

        // B. จัดการอัปโหลดรูปภาพ (ถ้ามี)
        $imagePath = null;
        if ($request->hasFile('image')) {
            // บันทึกไฟล์ลง folder 'storage/app/public/tickets'
            $imagePath = $request->file('image')->store('tickets', 'public');
        }

        // C. บันทึกข้อมูลลง Database
        $ticket = Ticket::create([
            'user_id' => Auth::id(), // ดึง ID ของคนที่ Login อยู่มาใส่
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'image_path' => $imagePath,
            'status' => 'pending', // สถานะเริ่มต้นคือ "รอดำเนินการ"
        ]);

        // auto-assign function (สมมติว่าเราเขียนฟังก์ชันนี้ไว้ใน Controller เดียวกัน)
        $this->autoAssign($ticket);

        $message = "🔔 มีงานแจ้งซ่อมใหม่!\nห้อง: " . (Auth::user()->room_number ?? '-') . "\nเรื่อง: " . $ticket->title . "\nรายละเอียด: " . $ticket->description . "\nความด่วน: " . $ticket->priority;
        $this->sendLineMessage($message);

        // D. ส่งกลับไปหน้าเดิมพร้อมข้อความแจ้งเตือน
        return redirect()->route('tickets.index')->with('success', 'แจ้งซ่อมเรียบร้อยแล้ว! ระบบกำลังดำเนินการจ่ายงาน');
    }

    private function autoAssign(Ticket $ticket)
    {
        // ขั้นที่ 1: ค้นหาช่างที่มี Skill ตรงกับหมวดหมู่งานนี้
        // โดยใช้ relationship 'skills' ที่เราเขียนไว้ใน User Model
        $eligibleTechnicians = \App\Models\User::where('role', 'technician')
            ->whereHas('skills', function ($query) use ($ticket) {
                $query->where('category_id', $ticket->category_id);
            })
            // ขั้นที่ 2: นับจำนวนงานที่ "ค้างมือ" ของช่างแต่ละคน (Load Balancing)
            // นับเฉพาะงานที่ยังไม่เสร็จ (pending, assigned, in_progress)
            ->withCount([
                'assignedTickets' => function ($query) {
                    $query->whereIn('status', ['pending', 'assigned', 'in_progress']);
                }
            ])
            // ขั้นที่ 3: เรียงลำดับจาก "งานน้อยสุด" ไปหามากสุด
            ->orderBy('assigned_tickets_count', 'asc')
            // (Optional) ถ้างานเท่ากัน ให้สุ่มเลือก เพื่อความยุติธรรม
            ->inRandomOrder()
            ->first(); // เลือกคนแรกที่ดีที่สุด

        // ขั้นที่ 4: ถ้าเจอช่างที่เหมาะสม ให้มอบหมายงานทันที
        if ($eligibleTechnicians) {
            $ticket->update([
                'technician_id' => $eligibleTechnicians->id,
                'status' => 'assigned' // เปลี่ยนสถานะเป็น "มอบหมายแล้ว"
            ]);

            // (อนาคต) ใส่โค้ดแจ้งเตือน LINE/Email หาช่างตรงนี้
            // Notification::send($eligibleTechnicians, new NewJobAssigned($ticket));
        }

        // ถ้าไม่เจอช่าง (เช่น ไม่มีใครถนัดงานนี้) Ticket จะยังเป็นสถานะ 'pending' และไม่มี technician_id
        // ซึ่งแอดมินสามารถเข้ามา Assign มือทีหลังได้
    }

    // 3. แสดงรายการแจ้งซ่อมของผู้ใช้ที่ Login อยู่
    public function index()
    {
        // ดึงเฉพาะใบงานของ "ฉัน" (User ที่ Login อยู่)
        $tickets = Ticket::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('tickets.index', compact('tickets'));
    }

    // แสดงรายละเอียดใบงาน (Ticket Detail)
    public function show($id)
    {
        // ดึงข้อมูล Ticket ตาม ID (ถ้าไม่เจอให้เด้ง 404)
        $ticket = Ticket::findOrFail($id);
        
        // เช็คความปลอดภัย: ให้ดูได้เฉพาะ เจ้าของเคส / ช่างที่รับงาน / แอดมิน
        // (ถ้าขี้เกียจเช็คละเอียด จะลบ if นี้ออกก่อนก็ได้ครับเพื่อทดสอบ)
        if (Auth::user()->role == 'resident' && Auth::id() != $ticket->user_id) {
            abort(403, 'คุณไม่มีสิทธิ์ดูใบงานนี้');
        }

        return view('tickets.show', compact('ticket'));
    }

    // 1. หน้ารายการงานของช่าง (My Jobs)
    public function jobs()
    {
        // บังคับ (Mock) ให้เป็นช่าง ID 2 หรือ 3 (ตามที่เรา Seed ไว้) เพื่อเทส
        $technicianId = Auth::id();

        // ดึงงานที่ได้รับมอบหมาย (เรียงตามความด่วน + วันที่)
        $jobs = Ticket::where('technician_id', $technicianId)
            ->whereIn('status', ['assigned', 'in_progress']) // เอาเฉพาะงานที่ยังไม่เสร็จ
            ->orderByRaw("CASE priority
    WHEN 'critical' THEN 1
    WHEN 'high' THEN 2
    WHEN 'medium' THEN 3
    WHEN 'low' THEN 4
    ELSE 5 END")
            ->orderBy('created_at', 'asc')
            ->get();

        return view('tickets.jobs', compact('jobs'));
    }

    // 2. ฟังก์ชันกดเปลี่ยนสถานะ (เช่น กดรับงาน / กดปิดงาน)
    public function updateStatus(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        // รับค่าสถานะใหม่มาจากปุ่มที่กด
        $newStatus = $request->status;

        $ticket->update(['status' => $newStatus]);

        return back()->with('success', 'อัปเดตสถานะงานเรียบร้อยแล้ว!');
    }

    public function close($id)
    {
        $ticket = Ticket::findOrFail($id);

        // ป้องกัน: ต้องเป็นเจ้าของเคส หรือ แอดมิน เท่านั้นถึงจะปิดได้
        if (Auth::id() !== $ticket->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'คุณไม่มีสิทธิ์ปิดงานนี้');
        }

        $ticket->update(['status' => 'closed']);

        return back()->with('success', 'ขอบคุณครับ! ปิดงานซ่อมเรียบร้อยแล้ว');
    }

    private function sendLineMessage($messageText)
    {
        $accessToken = env('LINE_CHANNEL_ACCESS_TOKEN');

        if (!$accessToken) {
            return;
        }

        // URL เปลี่ยนเป็น Messaging API
        $url = 'https://api.line.me/v2/bot/message/broadcast';

        // จัดรูปแบบข้อมูลเป็น JSON (ตามกฎใหม่ของ LINE)
        $data = [
            'messages' => [
                [
                    'type' => 'text',
                    'text' => $messageText
                ]
            ]
        ];

        // ยิง Request
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken,
        ]);

        $result = curl_exec($ch);
        curl_close($ch);
    }
}