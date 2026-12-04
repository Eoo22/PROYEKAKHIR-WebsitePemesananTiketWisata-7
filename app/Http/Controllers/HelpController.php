<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelpController extends Controller
{
    public function index()
    {
        return view('help.index');
    }

    public function contact(Request $request)
    {
        $request->validate([
            'contact_name'    => ['required', 'string', 'max:255'],
            'contact_email'   => ['required', 'email', 'max:255'],
            'contact_topic'   => ['required', 'string'],
            'contact_message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'contact_name.required'    => 'Nama wajib diisi.',
            'contact_email.required'   => 'Email wajib diisi.',
            'contact_email.email'      => 'Format email tidak valid.',
            'contact_topic.required'   => 'Pilih topik bantuan.',
            'contact_message.required' => 'Pesan wajib diisi.',
            'contact_message.min'      => 'Pesan minimal 10 karakter.',
        ]);

        // Log pesan ke Laravel log (tidak butuh DB atau mail config khusus)
        \Log::info('Travelinsa Help Request', [
            'name'    => $request->contact_name,
            'email'   => $request->contact_email,
            'topic'   => $request->contact_topic,
            'message' => $request->contact_message,
            'ip'      => $request->ip(),
            'at'      => now()->toDateTimeString(),
        ]);

        // Jika mail sudah dikonfigurasi, kirim email
        // Mail::to(config('travelinsa.contact_email', 'bantuan@travelinsa.id'))
        //     ->send(new \App\Mail\HelpRequest($request->all()));

        return redirect()
            ->route('help.index')
            ->with('help_success', 'Pesan Anda telah dicatat oleh sistem! Untuk respons cepat pada jam layanan (' . config('travelinsa.support_hours') . '), hubungi kami via WhatsApp ' . config('travelinsa.contact_phone') . ' atau email ' . config('travelinsa.contact_email') . '.');
    }
}
