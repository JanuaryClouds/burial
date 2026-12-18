<?php

namespace App\View\Components;

use App\Models\SystemSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\Component;

class PageFooter extends Component
{
    public function render(): View
    {
        return view('components.page-footer', [
            'email' => Gate::allows('view-client-help') ? null : SystemSetting::departmentEmail(),
        ]);
    }
}
