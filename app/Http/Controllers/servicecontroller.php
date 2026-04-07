<?php

namespace App\Http\Controllers;
use App\Models\Service;

use Illuminate\Http\Request;

class servicecontroller extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    // Validate input data
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'available' => 'required',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    // Check if the photo file is provided
    if ($request->hasFile('photo')) {
        $photo = $request->file('photo');

        // Check if the file is valid
        if ($photo->isValid()) {
            // Create a unique filename
            $imageName = time() . '.' . $photo->getClientOriginalExtension();

            // Move the file to the "public/services" directory
            $photo->move(public_path('services'), $imageName);

            // Add the filename to the validated data
            $validated['photo'] = $imageName;
        }
    }

    // Create a new service with the validated data
    Service::create($validated);

    return redirect()->back()->with('success', 'Service added successfully!');
}


    /**
     * Display the specified resource.
     */

    /**
     * Show the form for editing the specified resource.
     */


    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    // Find the service by ID
    $service = Service::findOrFail($id);

    // Validate the incoming request data
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'available' => 'required',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Optional photo validation
    ]);

    // Update other fields
    $service->name = $request->name;
    $service->price = $request->price;
    $service->available = $request->available;

    // Handle the photo upload if a new file is uploaded
    if ($request->hasFile('photo')) {
        // Delete the old photo if it exists
        if ($service->photo && file_exists(public_path('services/' . $service->photo))) {
            unlink(public_path('services/' . $service->photo));
        }

        // Store the new photo
        $photo = $request->file('photo');
        $imageName = time() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('services'), $imageName);

        // Update the service's photo field with the new image name
        $service->photo = $imageName;
    }

    // Save the updated service
    $service->save();

    // Redirect back with success message
    return redirect()->back()->with('success', 'Service mis à jour avec succès.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $services = Service::findOrfail($id);
        $services->delete();
        return back()->with('message', '✅ La chambre a été supprimée avec succès.');
    }

    public function showServices()
    {
        $services = Service::all();
        return view('services', compact('services'));
    }
}
