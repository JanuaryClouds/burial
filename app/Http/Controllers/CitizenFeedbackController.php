<?php

namespace App\Http\Controllers;

use App\Models\CitizenFeedback;
use App\Models\Faq;
use App\Models\SystemSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CitizenFeedbackController extends Controller
{
    private const COMMENT_LIMIT = 2000;

    public function help(): View
    {
        return view('client.help', [
            'pageTitle' => 'Help',
            'email' => SystemSetting::departmentEmail(),
            'faqs' => Faq::query()->inDisplayOrder()->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $submissionId = $request->old('submission_id');
        $comment = $request->old('comment');

        return view('client.feedback', [
            'pageTitle' => 'Feedback',
            'submissionId' => is_string($submissionId) && Str::isUuid($submissionId) ? $submissionId : Str::uuid()->toString(),
            'previousComment' => is_string($comment) ? $comment : '',
            'commentLimit' => self::COMMENT_LIMIT,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'submission_id' => ['required', 'uuid'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:'.self::COMMENT_LIMIT],
        ]);

        CitizenFeedback::query()->createOrFirst([
            'user_id' => $request->user()->getAuthIdentifier(),
            'submission_id' => strtolower($data['submission_id']),
        ], [
            'rating' => (int) $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return redirect()->route('client.feedback.create')->with('feedback_submitted', true);
    }
}
