<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Contracts\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        return view('system.faqs.index', ['pageTitle' => 'Frequently Asked Questions']);
    }

    public function edit(Faq $faq): View
    {
        return view('system.faqs.edit', ['pageTitle' => 'View FAQ', 'faq' => $faq]);
    }
}
