<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Http\Requests\AddAttendanceRequest;
use App\Http\Requests\UpdateAttendanceRequest;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::all();
        return view('attendances.index',compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $employees = Employee::all();
       
        return view('attendances.create',compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AddAttendanceRequest $request)
    {

         $exists = Attendance::where([
            'employee_id' => $request->employee_id,
            'date' => $request->date,
        ])->exists();
        
        if($exists) {
            return to_route('attendances.index')->with('error','Attendance for this employee on this date already exists');
        }
        $data = $request->validated();
        Attendance::create($data);
        return to_route('attendances.index')->with('success','Attendance created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        $employees = Employee::all();
        
        return view('attendances.edit',compact('employees','attendance'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAttendanceRequest $request, Attendance $attendance)
    {
        $data = $request->validated();
        
        $attendance->update($data);
        return to_route('attendances.index')->with('success','Attendance updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Attendance $attendance)
    {
        
        $attendance->delete();
        return to_route('attendances.index')->with('success','Attendance deleted successfully');
    }

    /**
     * Will save the employee image
     */
   

}
