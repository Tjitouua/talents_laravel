<?php

namespace App\Http\Controllers\API;

use App\Models\Salaries;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SalariesController extends Controller
{
    /**
     * Display all the salaries in the database.
     */
    public function index()
    {
        return response()->json(Salaries::all());
    }

    
//  If email already exists, update instead of creating a new record.
 
   public function store(Request $request)
{
    // Validate required fields
    $request->validate([
         'name' => 'required|string|max:255',
         'email' => 'required|string|max:255',
         'currency' => 'required|string|max:255',
         'local_salary' => 'required|string|max:255',
         'euro_salary' => 'nullable|string|max:255',
         'commission' => 'nullable|string|max:255',
    ]);

    // Default values
    $commission = $request->commission ?? 500;
    $euro_salary = $request->euro_salary ?? 0;
    $display_salary = $euro_salary + $commission;

    // Check if email exists
    $salary = Salaries::where('email', $request->email)->first();

    if ($salary) {
        // Update existing record
        $salary->update([
            'name' => $request->name,
            'currency' => $request->currency,
            'local_salary' => $request->local_salary,
            'euro_salary' => $euro_salary,
            'commission' => $commission,
            'display_salary' => $display_salary,
        ]);
    } else {
        // Create new record
        $salary = Salaries::create([
            'name' => $request->name,
            'email' => $request->email,
            'currency' => $request->currency,
            'local_salary' => $request->local_salary,
            'euro_salary' => $euro_salary,
            'commission' => $commission,
            'display_salary' => $display_salary,
        ]);
    }

    return response()->json($salary, 201);
}






    
    // Displaying a specific salary.
    
    public function show($id)
    {
        return response()->json(Salaries::findOrFail($id));
    }



    // Admin updating the salaries 

    public function update(Request $request, $id)
      {
        $salary = Salaries::findOrFail($id);

    // Validate required fields
    $request->validate([
        'name' => 'required|string|max:255',
        'currency' => 'required|string|max:255',
        'local_salary' => 'required|string|max:255',
        'euro_salary' => 'nullable|string|max:255',
        'commission' => 'nullable|string|max:255',
    ]);

    // Default values
    $commission = $request->commission ?? 500;
    $euro_salary = $request->euro_salary ?? 0;
    $display_salary = $euro_salary + $commission;

    // Update record
    $salary->update([
        'name' => $request->name,
        'currency' => $request->currency,
        'local_salary' => $request->local_salary,
        'euro_salary' => $euro_salary,
        'commission' => $commission,
        'display_salary' => $display_salary,
    ]);

    return response()->json($salary);
}






    // Admin deleting a specific salary from the database
    public function destroy(string $id)
    {
        Salaries::findOrFail($id)->delete();
        return response()->json(['message' => 'Salary deleted']);
    }
}









