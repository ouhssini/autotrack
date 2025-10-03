<?php
namespace App\Http\Controllers;

use App\Http\Requests\StorePaperRequest;
use App\Http\Requests\UpdatePaperRequest;
use App\Models\Attachment;
use App\Models\Paper;
use App\Models\Type;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaperController extends Controller
{

    public function index()
    {
        $papers = Paper::with(['vehicle', 'type'])->latest()->paginate(15);
        return view('papers.index', compact('papers'));
    }

    public function create()
    {
        $types    = Type::all();
        $vehicles = Vehicle::all();
        return view('papers.create', compact('vehicles', 'types'));
    }

    public function store(StorePaperRequest $request)
    {

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        DB::transaction(function () use ($request, $vehicle) {
            $paper = $vehicle->papers()->create($request->validated());

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('attachments', 'public');
                    $paper->attachments()->create([
                        'file_path'     => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'uploaded_at'   => now(),
                    ]);
                }
            }
        });

        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Paper added.');
    }

    public function show(Paper $paper)
    {
        $paper->load(['attachments', 'vehicle', 'type']);
        return view('papers.show', compact('paper'));
    }

    public function edit(Paper $paper)
    {
        $types    = Type::all();
        $vehicles = Vehicle::all();
        return view('papers.edit', compact('paper', 'types', 'vehicles'));
    }

    public function update(UpdatePaperRequest $request, Paper $paper)
    {
        DB::transaction(function () use ($request, $paper) {
            // Update main paper fields
            $paper->update($request->safe()->except(['attachments', 'deleted_attachments']));

            // Handle new file uploads
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('attachments', 'public');
                    $paper->attachments()->create([
                        'file_path'     => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'uploaded_at'   => now(),
                    ]);
                }
            }

            // Handle attachment deletions
            if ($request->filled('deleted_attachments')) {
                $files = json_decode($request->input('deleted_attachments'), true);
                foreach ($files as $attId) {
                    $att = Attachment::find($attId);
                    if ($att) {
                        info('Deleting attachment: ' . $att->file_path);
                        Storage::disk('public')->delete($att->file_path);
                        $att->delete();
                    }
                }
            }
        });

        return redirect()->route('papers.show', $paper)->with('success', 'Paper updated.');
    }

    public function download(Paper $paper)
    {

        $attachments = $paper->attachments;
        if ($attachments->isEmpty()) {
            return back()->with('error', 'No attachments found for this paper.');
        }

        if ($attachments->count() == 1) {
            $attachment = $attachments->first();
            return Storage::disk('public')->download($attachment->file_path, $attachment->original_name);
        }

        // If there are multiple attachments, create a zip file for download
        $zipFileName = 'Documents_' . $paper->vehicle->model . '_' . $paper->issue_date->format('Ymd') . '.zip';
        $zipFilePath = storage_path('app/public/' . $zipFileName);

        // Create a zip file
        $zip = new \ZipArchive();
        if ($zip->open($zipFilePath, \ZipArchive::CREATE) === true) {
            foreach ($attachments as $attachment) {
                $zip->addFile(storage_path('app/public/' . $attachment->file_path), $attachment->original_name);
            }
            $zip->close();
        }

        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    }

    public function destroy(Paper $paper)
    {
        foreach ($paper->attachments as $att) {
            Storage::disk('public')->delete($att->file_path);
        }
        $paper->delete();
        return to_route('papers.index')->with('success', 'Paper deleted.');
    }
}
