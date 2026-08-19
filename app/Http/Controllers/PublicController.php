<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Information;
use App\Models\Faq;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PublicController extends Controller
{
    public function index()
    {
        // Generate captcha if not exists
        if (!Session::has('captcha_code')) {
            $this->generateCaptcha();
        }

        return view('public.home');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'captcha' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Kode captcha wajib diisi.',
        ]);

        // Validate Captcha
        $inputCaptcha = str_replace(' ', '', $request->input('captcha'));
        if ($inputCaptcha !== Session::get('captcha_code')) {
            return back()
                ->withErrors(['captcha' => 'Kode captcha yang Anda masukkan salah.'])
                ->withInput($request->only('email'));
        }

        // Attempt Login
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Clear captcha code
            Session::forget('captcha_code');

            return redirect()->intended('/admin');
        }

        return back()
            ->withErrors(['email' => 'Kombinasi Email dan Kata Sandi tidak cocok dengan data kami.'])
            ->withInput($request->only('email'));
    }

    public function refreshCaptcha()
    {
        $this->generateCaptcha();
        return response()->json(['captcha' => Session::get('captcha_code')]);
    }

    private function generateCaptcha()
    {
        $code = rand(100000, 999999);
        Session::put('captcha_code', (string) $code);
    }

    public function informations()
    {
        $informations = Information::where('status', 'Active')
            ->latest()
            ->paginate(9);

        return view('public.informations', compact('informations'));
    }

    public function informationDetail($id)
    {
        $information = Information::where('status', 'Active')->findOrFail($id);
        
        $relatedInformations = Information::where('status', 'Active')
            ->where('id', '!=', $id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.information-detail', compact('information', 'relatedInformations'));
    }

    public function faqs()
    {
        $faqs = Faq::where('is_active', true)->get();
        return view('public.faqs', compact('faqs'));
    }
}
