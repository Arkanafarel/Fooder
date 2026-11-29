<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerFeedbackController extends Controller
{
    public function create(Request $request): View
    {
        $this->ensureCustomer($request);

        return view('customer.feedback.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureCustomer($request);

        $data = $request->validate([
            'subjek' => ['required', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'max:5000'],
        ]);

        Feedback::create([
            'user_id' => $request->user()->id,
            'subjek' => $data['subjek'],
            'pesan' => $data['pesan'],
            'status' => 'baru',
        ]);

        return redirect()
            ->route('customer.feedback.create')
            ->with('success', 'Feedback berhasil dikirim dan tersimpan untuk ditindaklanjuti admin.');
    }

    private function ensureCustomer(Request $request): void
    {
        abort_unless($request->user()?->role === 'customer', 403);
    }
}
