<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ManualInstallController extends Controller
{
    public function storageInstall()
    {
        try {
            Artisan::call('storage:link');
            return back()->with('success', 'Storage linked is successfully.');
        } catch (\Throwable $th) {
            return back()->with('error', 'Storage not linked beacause ' . $th->getMessage());
        }
    }
}
