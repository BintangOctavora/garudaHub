<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // Halaman panel admin: tabel semua user + tabel semua proyek
    public function index()
    {
        $users = User::withCount(['projects', 'bids'])->orderBy('name')->get();

        $projects = Project::with(['client', 'category'])
            ->withCount('bids')
            ->latest('id')
            ->get();

        return view('admin.index', compact('users', 'projects'));
    }

    // Ubah peran user (client / developer / admin)
    public function updateRole(Request $request, User $user)
    {
        // Admin tidak boleh mengubah perannya sendiri, biar tidak terkunci dari panel admin
        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa mengubah peran akun sendiri.');

        $data = $request->validate([
            'role' => ['required', Rule::in(['client', 'developer', 'admin'])],
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('ok', "Peran {$user->name} diubah menjadi {$user->role}.");
    }

    // Hapus user (proyek & penawarannya ikut terhapus karena cascadeOnDelete)
    public function destroyUser(Request $request, User $user)
    {
        // Admin tidak boleh menghapus dirinya sendiri
        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa menghapus akun sendiri.');

        DB::transaction(function () use ($user) {
            // Proyek orang lain yang pemenangnya adalah bid user ini dibuka lagi,
            // supaya tidak ada proyek berstatus "ada pemenang" tapi pemenangnya hilang
            Project::whereIn('winning_bid_id', $user->bids()->pluck('id'))
                ->update(['winning_bid_id' => null, 'status' => 'open']);

            $user->delete();
        });

        return back()->with('ok', "User {$user->name} dihapus.");
    }

    // Hapus proyek (penawarannya ikut terhapus karena cascadeOnDelete)
    public function destroyProject(Project $project)
    {
        $project->delete();

        return back()->with('ok', "Proyek \"{$project->title}\" dihapus.");
    }
}
