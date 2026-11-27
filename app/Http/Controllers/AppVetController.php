<?php

namespace App\Http\Controllers;

use App\Support\PsData;
use Illuminate\View\View;

class AppVetController extends Controller
{
    public function agenda(): View
    {
        return view('pages.app.agenda', ['pageTitle' => 'Agenda']);
    }

    public function pets(): View
    {
        return view('pages.app.pets', ['pageTitle' => 'Pets']);
    }

    public function medicalRecord(int $id): View
    {
        $pet = PsData::petById($id);

        return view('pages.app.medical-record', [
            'pageTitle' => $pet['name'] ?? 'Prontuário',
            'petId' => $id,
            'pet' => $pet,
            'tutor' => $pet ? PsData::tutorById($pet['tutorId']) : null,
        ]);
    }
}
