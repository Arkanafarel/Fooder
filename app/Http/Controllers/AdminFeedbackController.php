<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminFeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $query = Feedback::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('subjek', 'ilike', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('nama', 'ilike', "%{$search}%")
                      ->orWhere('email', 'ilike', "%{$search}%"));
            });
        }

        $feedbacks  = $query->paginate(15)->withQueryString();
        $totalBaru  = Feedback::where('status', 'baru')->count();

        return view('admin.feedback.index', compact('feedbacks', 'totalBaru'));
    }

    public function show(Feedback $feedback): View
    {
        // Auto-mark as read when admin opens it
        if ($feedback->status === 'baru') {
            $feedback->update(['status' => 'dibaca']);
        }

        $feedback->load('user');

        return view('admin.feedback.show', compact('feedback'));
    }

    public function markRead(Feedback $feedback): RedirectResponse
    {
        $feedback->update(['status' => 'dibaca']);

        return redirect()
            ->route('admin.feedback')
            ->with('ok', 'Feedback ditandai sudah dibaca.');
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return redirect()
            ->route('admin.feedback')
            ->with('ok', 'Feedback berhasil dihapus.');
    }
}
