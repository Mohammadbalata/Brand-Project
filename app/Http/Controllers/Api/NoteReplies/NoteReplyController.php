<?php

namespace App\Http\Controllers\Api\NoteReplies;

use App\Http\Controllers\Controller;
use App\Models\DamageReportNote;
use Illuminate\Http\Request;

class NoteReplyController extends Controller
{
    public function store(Request $request, DamageReportNote $note)
    {
        if ($note->report->citizen_id !== authUser()->id) {
            return jsonResponse(
                false,
                403,
                __('app.api.messages.unauthorized'),
                []
            );
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $note->replies()->create([
            'content' => $validated['content'],
            'citizen_id' => authUser()->id,
        ]);

        return jsonResponse(
            true,
            201,
            __('app.api.messages.note_reply_created_successfully'),
            ['note_reply' => $note->replies()->latest()->first()]
        );
    }
}
