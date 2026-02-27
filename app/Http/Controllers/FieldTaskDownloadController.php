<?php

namespace App\Http\Controllers;

use App\Models\FieldTask;
use Illuminate\Support\Facades\View;

class FieldTaskDownloadController extends Controller
{
    public function download(FieldTask $fieldTask)
    {
        $user = authPanelUser();

        // Basic authorization check


        $fieldTask->load([
            'damageReport.citizen',
            'damageReport.neighborhood',
            'damageReport.gisFlags',
            'fieldTeam.members.user',
            'activatedBy',
        ]);

        // Render Blade view
        $html = View::make('pdf.field-task-order', [
            'task' => $fieldTask,
            'report' => $fieldTask->damageReport,
            'team' => $fieldTask->fieldTeam,
            'activatedBy' => $fieldTask->activatedBy,
        ])->render();


        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
