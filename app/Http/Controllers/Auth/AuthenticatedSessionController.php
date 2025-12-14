<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $role = $request->user()->role; // ดึงบทบาทของคนที่เพิ่งล็อกอิน

        if ($role === 'admin') {
            // ถ้าเป็นแอดมิน -> ไปหน้าแดชบอร์ดผู้บริหาร
            return redirect()->intended(route('admin.dashboard'));
        } 
        elseif ($role === 'technician') {
            // ถ้าเป็นช่าง -> ไปหน้ารับงาน
            return redirect()->intended(route('tickets.jobs'));
        } 
        elseif ($role === 'resident') {
            // ถ้าเป็นลูกบ้าน -> ไปหน้ารายการแจ้งซ่อมของตัวเอง
            return redirect()->intended(route('tickets.index'));
        }

        // --- จบส่วนที่เพิ่มใหม่ ---

        // (เผื่อกรณีไม่มี role หรือหลุดเงื่อนไข ให้ไปหน้า dashboard เดิมกันเหนียว)
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
