<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusCekController extends Controller
{
    /**
     * Show the public status check form.
     */
    public function show(): View
    {
        return view('cek-status.index');
    }

    /**
     * Look up an application by registration number and show its status.
     */
    public function check(Request $request): RedirectResponse
    {
        $request->validate([
            'registration_number' => ['required', 'string'],
        ]);

        $registrationNumber = trim((string) $request->registration_number);

        $application = Application::where('registration_number', $registrationNumber)->first();

        if (! $application) {
            return back()->withInput()
                ->withErrors([
                    'registration_number' => 'Nomor registrasi tidak ditemukan. Periksa kembali nomor yang Anda simpan.',
                ]);
        }

        return redirect()
            ->route('cek-status.result', $application->registration_number);
    }

    /**
     * Show the status result for a given registration number.
     */
    public function result(string $registrationNumber): View|RedirectResponse
    {
        $application = Application::where('registration_number', $registrationNumber)->first();

        if (! $application) {
            abort(404, 'Pendaftaran tidak ditemukan.');
        }

        return view('cek-status.result', [
            'application' => $application,
        ]);
    }
}
