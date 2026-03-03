<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParentController extends Controller
{
    // Display all parents
    public function index()
    {
        $parents = ParentModel::orderBy('id')->get(); // get from database
        return view('parents.index', compact('parents'));
    }

    // Store new parent
        public function store(Request $request)
        {
            $request->validate([
                'father_name'    => 'required|string|max:255',
                'mother_name'    => 'required|string|max:255',
                'contact_number' => 'required|digits:11', // 11 digits only
                'email'          => 'nullable|email|max:255',
            ]);

            // Get all existing IDs in ascending order
            $existingIds = DB::table('parents')->orderBy('id')->pluck('id')->toArray();

            // Find the first available (missing) ID
            $nextId = 1;
            for ($i = 1; $i <= (count($existingIds) + 1); $i++) {
                if (!in_array($i, $existingIds)) {
                    $nextId = $i;
                    break;
                }
            }

            // Insert the new parent with the next available ID
            DB::table('parents')->insert([
                'id'             => $nextId,
                'father_name'    => $request->father_name,
                'mother_name'    => $request->mother_name,
                'contact_number' => $request->contact_number,
                'email'          => $request->email,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            return back()->with('success', 'Parent added successfully.');
        }

        // Delete parent
        public function destroy($id)
        {
            $parent = ParentModel::findOrFail($id);
            $parent->delete(); // the deleted ID will now be free for future inserts
            return back()->with('success', 'Parent deleted successfully.');
        }
}