<?php

namespace App\Http\Controllers;

use App\Models\GuestBook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestBookController extends Controller
{
    public function adminIndex(Request $request): View
    {
        $messages = GuestBook::latest()->paginate(20);
        $unreadCount = GuestBook::whereNull('read_at')->count();

        return view('admin.guestbook', compact('messages', 'unreadCount'));
    }

    public function markRead(GuestBook $guestbook): RedirectResponse
    {
        if ($guestbook->read_at === null) {
            $guestbook->update(['read_at' => now()]);
        }

        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function markAllRead(): RedirectResponse
    {
        GuestBook::whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Semua pesan buku tamu ditandai sudah dibaca.');
    }

    public function destroy(GuestBook $guestbook): RedirectResponse
    {
        $guestbook->delete();

        return back()->with('success', 'Pesan buku tamu berhasil dihapus.');
    }
}
