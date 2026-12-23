<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class MessageController extends Controller
{
    /**
     * Display all active leadership and institutional messages.
     */
    public function index(): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $messages = Message::query()
            ->active()
            ->ordered()
            ->get();

        return view('messages.index', compact('messages', 'siteSettings'));
    }

    /**
     * Display a single message on its standalone page.
     */
    public function show(Message $message): View
    {
        abort_unless($message->is_active, 404);

        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $otherMessages = Message::query()
            ->active()
            ->where('id', '!=', $message->id)
            ->ordered()
            ->take(3)
            ->get();

        return view('messages.show', compact('message', 'otherMessages', 'siteSettings'));
    }
}
