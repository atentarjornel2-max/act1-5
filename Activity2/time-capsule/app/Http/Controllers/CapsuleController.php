<?php

namespace App\Http\Controllers;

use App\Models\Capsule;
use Illuminate\Http\Request;

class CapsuleController extends Controller
{
   public function index(Request $request)
{
    $query = Capsule::query();

    if ($request->search) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    $capsules = $query->latest()->paginate(5);

    return view('capsules.index', compact('capsules'));
}
    public function create()
    {
        return view('capsules.create');
    }

   public function store(Request $request)
{

    $data = $request->validate([
        'title' => 'required',
        'message' => 'required',
        'owner_name' => 'required',
        'unlock_date' => 'required',
        'image' => 'nullable|image'
    ]);


    if ($request->hasFile('image')) {

        $image = $request->file('image');

        $filename = time() . '.' . $image->getClientOriginalExtension();

        $image->move(public_path('images'), $filename);

        $data['image'] = $filename;
    }

    Capsule::create($data);

   
    return redirect()->route('capsules.index')
        ->with('success', 'Capsule created successfully!');

}

    public function show(Capsule $capsule)
    {
        return view('capsules.show', compact('capsule'));
    }

    public function edit(Capsule $capsule)
    {
        return view('capsules.edit', compact('capsule'));
    }

   public function update(Request $request, Capsule $capsule)
{
    $request->validate([
        'title' => 'required',
        'message' => 'required',
        'owner_name' => 'required',
        'unlock_date' => 'required|date',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    $data = $request->all();

    $data['status'] = now()->toDateString() >= $request->unlock_date
        ? 'unlocked'
        : 'locked';

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images'), $filename);
        $data['image'] = $filename;
    }

    $capsule->update($data);

    return redirect()->route('capsules.index')
        ->with('success', 'Capsule updated!');
}
    public function destroy(Capsule $capsule)
    {
        $capsule->delete();

        return redirect()->route('capsules.index')
            ->with('success', 'Capsule deleted successfully!');
    }
}
