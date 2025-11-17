<?php

namespace App\Http\Controllers;

use App\Models\Hackathon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


class HackathonController extends Controller
{
    public function index()
    {
        return view('hackathon.index');
    }

    public function store(Request $request)
    {
      
      $validator = Validator::make($request->all(), [
          'college_name' => 'required|string|max:255',
          'first_name' => 'required|string|max:255',
          'last_name' => 'required|string|max:255',
          'team_name' => 'required|string|max:255',
          // 'team_members' => 'required|array', 
          'phone_no' => 'required|string|max:20', 
          'email' => 'required|email', 
          'project_file' => 'required|mimes:pdf|max:5120', 
      ]);

      if ($validator->fails()) {
          return response()->json([
              'status' => false,
              'message' => 'Validation failed',
              'errors' => $validator->errors()
          ], 422);
      }

      $filename = null;
      $filePath = 'project_ideas/project_file'; 

      if ($request->hasFile('project_file')) {
          $file = $request->file('project_file');
         
          $filename = time() . '_' . $file->getClientOriginalName(); 
          $file->move(public_path($filePath), $filename);
      } else {
        
          return response()->json([
              'status' => false,
              'message' => 'Project file missing'
          ], 400);
      }
      
      $data = new Hackathon();
      $data->role_id = strip_tags($request->input('role_id', 2));
      $data->college_name = strip_tags($request->input('college_name', null));
      $data->first_name = strip_tags($request->input('first_name', null));
      $data->last_name = strip_tags($request->input('last_name', null));
      $data->team_name = strip_tags($request->input('team_name', null));
      $members = $request->input('team_members', []);
      if (is_string($members)) {
          $members = json_decode($members, true);
      }
      if (!is_array($members)) {
          $members = [];
      }
      $data->team_members = json_encode($members);

      $data->phone_no = $request->input('phone_no');
      $data->email = strip_tags($request->input('email', null));
      $data->password = Hash::make($request->input('password',NULL)); 
      $data->project_file = $filename; 
      
    
      $data->ip_address = $request->ip();
      $data->browser_name = $request->header('User-Agent');
    
      $data->platform = 'web'; 
      $data->device_type = 'desktop'; 
      $data->full_user_agent = $request->header('User-Agent');
      
  
      $data->token = generateToken(10); 
      $data->guid = generateToken(30); 

      $now = Carbon::now('Asia/Kolkata')->toDateTimeString();
      $data->updated_at = $now;
      $data->created_at = $now;
      
   
      $result = $data->save(); 

  
      if ($result) {
          $data->makeHidden(['password', 'ip_address', 'full_user_agent', 'token']);
          $data->project_file_url = asset('project_ideas/project_file/' . $data->project_file);
          return response()->json([
              'status' => 200, 
              'message' => 'Your Ideas can be stored Successfully', 
              'data' => $data
          ]);
      } else {
          return response()->json([
              'status' => 400, 
              'message' => "Failed To Add Response!"
          ], 400);
      }
    }

    public function list(Request $request)
    {
        try {

            $valid = Validator::make($request->all(), []);

            if ($valid->fails()) {
                return response()->json(['status' => 400, 'error' => $valid->errors()], 400);
            }

            $developer = new Hackathon();
            $data = [];

            $data['offset'] = $request->input('offset');
            $data['limit'] = $request->input('limit');

            if ($request->filled('sortby') && $request->filled('sorttype')) {
                $data['sortby'] = $request->input('sortby');
                $data['sorttype'] = $request->input('sorttype');
            }

             if ($request->has('search') && $request->input('search') != "") {
                $data['search'] = $request->input('search');
            }

            if ($request->filled('guid')) {
                $data['guid'] = $request->input('guid');
            }

            if ($request->filled('role_id')) {
                $data['role_id'] = $request->input('role_id');
            }

            $developerData = $developer->getallteams($data);

            return response()->json([
                'status' => 200,
                'count' => $developerData['total'],
                'message' => 'List Fetched Successfully',
                'data' => $developerData['data']
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getalldeveloper: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 500,
                'message' => 'An error occurred while fetching developers',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        $valid = Validator::make($request->all(), [
            "student_id" => "required",
        ]);

        if ($valid->fails()) {
            return response()->json(['status' => 400, 'error' => $valid->errors()], 400);
        }

        $hackathon = Hackathon::where('student_id', $request->input('student_id'))->first();

        if (!$hackathon) {
            return response()->json(['status' => 404, 'error' => 'Hackathon record not found'], 404);
        }

      
        $filename = $hackathon->project_file; 
        $filePath = 'project_ideas/project_file';

        if ($request->hasFile('project_file')) {
            $file = $request->file('project_file');

            // Delete old file if it exists
            $oldFile = public_path($filePath . '/' . $hackathon->project_file);
            if (file_exists($oldFile) && $hackathon->project_file) {
                unlink($oldFile);
            }

            // Save new file
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path($filePath), $filename);

            $hackathon->project_file = $filename;
        }

      
        $hackathon->college_name = $request->input('college_name', $hackathon->college_name);
        $hackathon->first_name = $request->input('first_name', $hackathon->first_name);
        $hackathon->last_name = $request->input('last_name', $hackathon->last_name);
        $hackathon->team_name = $request->input('team_name', $hackathon->team_name);
         if ($request->has('team_members')) {

          $members = $request->input('team_members');

          // If input is JSON encoded string
         $members = $request->input('team_members');
          if (is_string($members)) {
              $decoded = json_decode($members, true);
              if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                  $members = $decoded;
              }
          }

          // Normalize array
          if (is_array($members)) {
              // Ensure clean values
              $cleanMembers = array_filter(array_map(fn($m) => trim($m), $members));
          } else {
              $cleanMembers = [];
          }

          // Save FINAL list — replacing old values
          $hackathon->team_members = json_encode(array_values($cleanMembers));
      }

        $hackathon->phone_no = $request->input('phone_no', $hackathon->phone_no);
        $hackathon->email = $request->input('email', $hackathon->email);

        if ($request->filled('password')) {
            $hackathon->password = Hash::make($request->input('password'));
        }

        $hackathon->updated_by = $request->input('updated_by');
        $hackathon->updated_at = Carbon::now('Asia/Kolkata')->toDateTimeString();

        $result = $hackathon->save();

        if ($result) {
            $hackathon->makeHidden(['password', 'ip_address', 'full_user_agent', 'token']);
           $hackathon->project_file_url = url('public/project_ideas/project_file/' . $hackathon->project_file);


            return response()->json([
                'status' => 200,
                'message' => 'Hackathon Record Updated Successfully',
                'data' => $hackathon
            ]);
        } else {
            return response()->json([
                'status' => 400,
                'error' => "Something went wrong while updating."
            ], 400);
        }
    }

    public static function delete(Request $request)
    {

        $valid = Validator::make($request->all(), [
            "student_id" => "required",
        ]);

        if ($valid->fails()) {
            return response()->json(['status' => 400, 'error' => $valid->errors()], 400);
        } else {
            $data = new Hackathon();
            $result = $data->where('student_id', $request->input('student_id'))->update([
                'status' => 0,
                'updated_by' => $request->input('student_id'),
                'updated_at' => Carbon::now()->toDateTimeString()
            ]);
            if ($result) {
                return response()->json(['status' => 200, 'data' => "Team Deleted Successfully"]);
            } else {
                return response()->json(['status' => 400, 'error' => 'Something went wrong.'], 400);
            }
        }
    }

    public function success()
    {
        if (!session('success')) {
            return redirect()->route('hackathon.index');
        }
        return view('hackathon.success');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Hackathon::where('status', 1)
            ->where('email', $request->input('email'))
            ->first();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'success' => false,
                'message' => 'Invalid email Id'
            ], 401);
        }

        // ✅ Correct password check
        if (!Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'status' => 401,
                'success' => false,
                'message' => 'Invalid password'
            ], 401);
        }

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Login Successfully',
            'data' => $user
        ], 200);
    }

    public function set_session(Request $request)
    {
        $userdata = json_decode($request->userdata, true);
        Session::put('userdata', $userdata);
        return response()->json(['status' => 200]);
    }

    public function destroy(Request $request)
    {
        Session::flush();
        return redirect()->route('login');
        // return response()->json(['status' => 200, 'message' => 'Logged out successfully']);
    }


}