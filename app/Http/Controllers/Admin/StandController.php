<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Stand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stands = \App\Models\Stand::with('event')->get();
        return view('dashboards.admin.stands.index', compact('stands'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $events = Event::all();
        return view('dashboards.admin.stands.create', compact('events'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'facilities' => 'nullable|string',
            'map_coordinates' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'sales_start' => 'nullable|date',
            'sales_end' => ['nullable', 'date', 'after:sales_start', new \App\Rules\StandSalesEndBeforeEventEnd($request->event_id)]
        ]);

        $standData = [
            'event_id' => $request->event_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'booked' => 0,
            'size' => $request->size,
            'location' => $request->location,
            'facilities' => $request->facilities,
            'map_coordinates' => $request->map_coordinates,
            'is_active' => $request->is_active ? true : false,
            'sales_start' => $request->sales_start,
            'sales_end' => $request->sales_end
        ];

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('stands', 'public');
            $standData['image'] = $imagePath;
        }
        try {
            $stand = Stand::create($standData);

            return redirect()->route('admin.stands.show', $stand->id)
                ->with('success', 'Stand created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error creating stand: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Load with eager loading including all booking fields
        $stand = Stand::with(['event', 'bookings' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        // Count bookings for display
        $stand->bookings_count = $stand->bookings->count();

        return view('dashboards.admin.stands.show', compact('stand'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $stand = Stand::findOrFail($id);
        $events = Event::all();
        return view('dashboards.admin.stands.edit', compact('stand', 'events'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $stand = \App\Models\Stand::findOrFail($id);

        $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:' . $stand->booked, // Can't reduce below booked amount
            'size' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'facilities' => 'nullable|string',
            'map_coordinates' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'sales_start' => 'nullable|date',
            'sales_end' => ['nullable', 'date', 'after:sales_start', new \App\Rules\StandSalesEndBeforeEventEnd($request->event_id)]
        ]);

        $standData = [
            'event_id' => $request->event_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'size' => $request->size,
            'location' => $request->location,
            'facilities' => $request->facilities,
            'map_coordinates' => $request->map_coordinates,
            'is_active' => $request->is_active ? true : false,
            'sales_start' => $request->sales_start,
            'sales_end' => $request->sales_end
        ];

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($stand->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($stand->image);
            }
            $imagePath = $request->file('image')->store('stands', 'public');
            $standData['image'] = $imagePath;
        }
        try {
            $stand->update($standData);

            return redirect()->route('admin.stands.show', $stand->id)
                ->with('success', 'Stand updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error updating stand: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stand = \App\Models\Stand::findOrFail($id);

        // Check if stand has any bookings
        $bookingCount = $stand->bookings()->count();

        if ($bookingCount > 0) {
            return back()->with('error', "Cannot delete this stand as it already has {$bookingCount} bookings.");
        }

        $stand->delete();

        return redirect()->route('admin.stands.index')
            ->with('success', 'Stand deleted successfully.');
    }
}
