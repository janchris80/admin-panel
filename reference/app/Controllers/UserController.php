<?php

namespace App\Controllers;

use App\Models\User;
use Core\Controller;
use Core\Request;

class UserController extends Controller
{
    public function index()
    {
        // Code to show all User records
        return $this->view('user.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('user.create');
    }

    public function store()
    {
        // Code to store new User record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('user.edit');
    }

    public function update($id)
    {
        // Code to update User record
    }

    public function destroy($id)
    {
        // Code to delete User record
    }

    public function getUsers(Request $request)
    {
        // Get DataTables parameters
        $draw = $request->input('draw', 1);
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $searchValue = $request->input('search')['value'] ?? '';
        $orderColumnIndex = $request->input('order')[0]['column'] ?? 0;
        $orderDirection = $request->input('order')[0]['dir'] ?? 'asc';

        // Define column mapping (these must match your table columns)
        $columns = ['id', 'name', 'email', 'created_at'];
        $orderColumn = $columns[$orderColumnIndex] ?? 'id';

        // Total records
        $totalRecords = User::query()->count();

        // Query filtered records
        $query = User::query();
        if (!empty($searchValue)) {
            $query
                ->where('first_name', 'LIKE', "%$searchValue%")
                ->orWhere('middle_name', 'LIKE', "%$searchValue%")
                ->orWhere('last_name', 'LIKE', "%$searchValue%")
                ->orWhere('email', 'LIKE', "%$searchValue%");
        }
        $filteredRecords = $query->count();

        // Apply ordering and pagination
        $users = $query->orderBy($orderColumn, $orderDirection)
            ->limit($length)
            ->offset($start)
            ->get();

        // Format response
        $response = [
            'draw' => intval($draw),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $users
        ];

        // Return JSON response
        return response()->json($response);
    }

}
