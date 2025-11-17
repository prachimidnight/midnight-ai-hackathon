<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
class Hackathon extends Model
{
    use HasFactory;

    protected $table = 'tbl_hackathon'; 
    protected $primaryKey = 'student_id';
    protected $casts = [
        'team_members' => 'array',
    ];

    protected $fillable = [
        'student_id',
        'role_id',
        'college_name',
        'first_name',
        'last_name',
        'team_name',
        'team_members', 
        'phone_no',
        'email',
        'project_file', 
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
        'ip_address',
        'browser_name',
        'platform',
        'device_type',
        'referrer_url',
        'full_user_agent',
        'status',
        'password',
        'guid',
        'token',
        'status',
    ];

    // In your Hackathon Model (or wherever getallteams is defined)

  public static function getallteams($data)
    {
        $query = DB::table('tbl_hackathon as h')
            ->leftjoin('tbl_user_roles as u', 'h.role_id', '=', 'u.role_id')
            ->select(
                'h.student_id',
                'h.college_name',
                'h.first_name',
                'h.last_name',
                'h.team_name',
                'h.team_members',
                'h.phone_no',
                'h.email',
                'h.project_file',
                'h.guid',
                'h.created_at',
                'u.role_id'
            )
            ->where('h.status', 1);

         if (array_key_exists('search', $data) && isset($data['search'])) {
            $searchTerm = $data['search'];
            $query = $query->where(function ($query) use ($searchTerm) {
                $query->orWhere('h.college_name', 'like', '%' . $searchTerm . '%');
                $query->orWhere('h.first_name', 'like', '%' . $searchTerm . '%');
                $query->orWhere('h.last_name', 'like', '%' . $searchTerm . '%');
                $query->orWhere('h.team_name', 'like', '%' . $searchTerm . '%');
                $query->orWhere('h.email', 'like', '%' . $searchTerm . '%');
            });
        }

        if (array_key_exists('guid', $data) && isset($data['guid'])) {
            $query = $query->where('h.guid', '=', $data['guid']);
        }

         if (array_key_exists('role_id', $data) && isset($data['role_id'])) {
            $query = $query->where('u.role_id', '=', $data['role_id']);
        }

        if (array_key_exists('sortby', $data) && isset($data['sortby']) &&
            array_key_exists('sorttype', $data) && isset($data['sorttype'])) {

            $query->orderBy('h.' . $data['sortby'], $data['sorttype']);
        } else {
            $query->orderBy('h.student_id', 'desc');
        }

        $totalCount = $query->count();

        if (array_key_exists('offset', $data) && isset($data['offset']) &&
            array_key_exists('limit', $data) && isset($data['limit'])) {
            $query->offset($data['offset'])->limit($data['limit']);
        }

        $result = $query->get();

       foreach ($result as $item) {

            if (!empty($item->team_members)) {

                $raw = $item->team_members;
                if (is_array($raw)) {
                    $members = $raw;
                }
                else if (is_string($raw) && json_decode($raw, true) !== null) {
                    $members = json_decode($raw, true);
                }
                else {
                    $members = explode(',', $raw);
                }
                $item->team_members = collect($members)
                    ->map(fn($m) => trim($m, " /\"'"))
                    ->filter()
                    ->values()
                    ->all();
            } 
            else {
                $item->team_members = [];
            }

          if (!empty($item->project_file)) {
              $item->project_file_url =  url('public/project_ideas/project_file/' . $item->project_file);
          } else {
              $item->project_file_url = null;
          }
      
         }
          $response = [
              'total' => $totalCount,
              'data' => $result,
          ];

          return $response;
    }

}