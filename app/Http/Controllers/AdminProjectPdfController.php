<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminProjectPdfController extends Controller
{
    public function download()
    {
        $projects = Project::all();

        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('data-projects.pdf');
    }
}
