<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResidentRequest;
use App\Models\Resident;
use App\Mail\ResidentRegistered;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ResidentController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->only(['create','store','edit','update','destroy']);
    }
    public function index()
    {
        $residents = Resident::paginate(20);
        return view('residents.index', compact('residents'));
    }

    /**
     * Export residents as CSV for Excel.
     */
    public function export()
    {
        $fileName = 'residents_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $columns = ['First Name','Other Names','Email','Phone','Room Number','Photo Path','Created At'];

        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            Resident::chunk(200, function($residents) use ($file) {
                foreach ($residents as $r) {
                    fputcsv($file, [
                        $r->first_name,
                        $r->other_names,
                        $r->email,
                        $r->phone,
                        $r->room_number,
                        $r->photo_path,
                        optional($r->created_at)->toDateTimeString(),
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        return view('residents.create');
    }

    public function store(StoreResidentRequest $request)
    {
        $validated = $request->validated();
        
        $resident = new Resident($validated);
        
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('residents', 'public');
            $resident->photo_path = $path;
        }
        
        $resident->save();

        // Send registration email to the resident if an email address was provided.
        if (!empty($resident->email)) {
            try {
                Mail::to($resident->email)->send(new ResidentRegistered($resident));
            } catch (\Exception $e) {
                // Log and continue so admin flow is not broken by mail failures.
                Log::error('Failed sending resident registration email for resident id ' . $resident->id . ': ' . $e->getMessage());
            }
        }
        
        if ($request->has('add_another')) {
            return redirect()->route('residents.create')->with('success', 'Resident created. You can add another.');
        }

        // Flash a one-time flag and the last added resident id so the index view
        // can show a single "Add another" button immediately after that resident.
        return redirect()->route('residents.index')
            ->with('success', 'Resident created successfully.')
            ->with('show_add_another', true)
            ->with('last_added_resident_id', $resident->id);
    }

    public function show(Resident $resident)
    {
        return view('residents.show', compact('resident'));
    }

    public function edit(Resident $resident)
    {
        return view('residents.edit', compact('resident'));
    }

    public function update(StoreResidentRequest $request, Resident $resident)
    {
        $validated = $request->validated();
        
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('residents', 'public');
            $validated['photo_path'] = $path;
        }
        
        $resident->update($validated);
        
        return redirect()->route('residents.index')->with('success', 'Resident updated successfully.');
    }

    public function destroy(Resident $resident)
    {
        $resident->delete();
        return redirect()->route('residents.index')->with('success', 'Resident deleted successfully.');
    }

    /**
     * Upload or update a resident's photo (admin only).
     */
    public function uploadPhoto(Resident $resident)
    {
        // Accept either a file upload or a camera base64 capture
        if (request()->has('camera_capture') && request()->input('camera_capture')) {
            request()->validate([
                'camera_capture' => 'required|string',
            ]);

            $imageData = request()->input('camera_capture');
            if (strpos($imageData, ',') !== false) {
                $imageData = explode(',', $imageData)[1];
            }

            $imageBinary = base64_decode($imageData);
            if ($imageBinary === false) {
                return redirect()->back()->withErrors(['photo' => 'Invalid captured image data.']);
            }

            $filename = 'residents/' . uniqid() . '.jpg';
            \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $imageBinary);

            $resident->photo_path = $filename;
            $resident->save();

            return redirect()->back()->with('success', 'Photo captured and saved successfully.');
        }

        request()->validate([
            'photo' => 'required|image|max:5120', // max 5MB
        ]);

        $path = request()->file('photo')->store('residents', 'public');
        $resident->photo_path = $path;
        $resident->save();

        return redirect()->back()->with('success', 'Photo uploaded successfully.');
    }
}
