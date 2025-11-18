<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    // GET /api/members
    public function index()
    {
        return response()->json(Member::all(), 200);
    }

    // POST /api/members
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:members,student_id',
            'name'       => 'required|string',
            'email'      => 'required|email|unique:members,email',
        ]);

        $member = Member::create($validated);

        return response()->json($member, 201);
    }

    // GET /api/members/{id}
    public function show($id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        return response()->json($member, 200);
    }

    // PATCH /api/members/{id}
    public function update(Request $request, $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        $validated = $request->validate([
            'student_id' => [
                'required',
                Rule::unique('members')->ignore($member->id)
            ],
            'name'  => 'required|string',
            'email' => [
                'required',
                'email',
                Rule::unique('members')->ignore($member->id)
            ],
        ]);

        $member->update($validated);

        return response()->json($member, 200);
    }

    // DELETE /api/members/{id}
    public function destroy($id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        $member->delete();

        return response()->json(null, 204);
    }
}
