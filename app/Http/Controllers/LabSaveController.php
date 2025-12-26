<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SharedData;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class LabSaveController extends Controller
{
    public function index()
    {
        return view('upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files.*' => 'nullable|file|max:51200', // 50MB
            'expiry' => 'required|in:24,48',
            'text_data' => 'nullable|string'
        ]);

        $code = random_int(100000, 999999);
        $expiresAt = Carbon::now()->addHours($request->expiry);
        $files = [];

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $originalName = $file->getClientOriginalName();
                $storedName = time() . '_' . $originalName;

                $file->storeAs('uploads', $storedName, 'public');

                $files[] = [
                    'stored' => $storedName,
                    'original' => $originalName
                ];
            }
        }

        SharedData::create([
            'share_code' => $code,
            'files' => json_encode($files),
            'text_data' => $request->text_data,
            'expires_at' => $expiresAt,
        ]);

        return view('success', compact('code'));
    }

    public function accessPage()
    {
        return view('access');
    }

    public function fetch(Request $request)
{
    $data = SharedData::where('share_code', $request->code)
        ->where('expires_at', '>', now())
        ->first();

    if (!$data) {
        return back()->with('error', 'Invalid or expired code');
    }

    // 🔴 FORCE files to always be an array
    $data->files = is_string($data->files)
        ? json_decode($data->files, true)
        : ($data->files ?? []);

    return view('result', compact('data'));
}

    public function downloadZip($code)
    {
        $data = SharedData::where('share_code', $code)->firstOrFail();
        $files = $data->files;

        $zipName = "LabSave_$code.zip";
        $zipPath = storage_path("app/public/$zipName");

        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        foreach ($files as $file) {
            $zip->addFile(
                storage_path("app/public/uploads/" . $file['stored']),
                $file['original']
            );
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
}
