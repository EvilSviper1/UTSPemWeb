<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        return view('members.index', [
            'members' => Member::query()->orderBy('nim')->get(),
        ]);
    }

    public function create()
    {
        return view('members.form', ['member' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'integer', 'min:0', 'max:2147483647', 'unique:human,nim'],
            'description' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'url', 'max:2048'],
        ]);

        Member::create($data);

        return redirect()->route('members.index')
            ->with('success', 'Biodata berhasil diperbarui.');
    }

    public function edit(Member $member)
    {
        return view('members.form', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nim' => [
                'required',
                'integer',
                'min:0',
                'max:2147483647',
                Rule::unique('human', 'nim')->ignore($member->getKey(), $member->getKeyName()),
            ],
            'description' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'url', 'max:2048'],
        ]);

        $member->update($data);

        return redirect()->route('members.index')
            ->with('success', 'Biodata berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Biodata berhasil dihapus.');
    }
}
