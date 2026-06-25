<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Jurusan;
class JurusanController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::all();
        return view('admin/jurusan/index', compact('jurusan'));
    }

    public function create()
    {
        return view('admin/jurusan/create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => ['required', 'string', 'max:50', 'unique:tbl_jurusan,nama_jurusan'],
        ], [
            'nama_jurusan.required' => 'Nama jurusan wajib diisi',
            'nama_jurusan.unique' => 'Nama jurusan sudah digunakan',
        ]);
        Jurusan::create([
            'nama_jurusan' => $request->nama_jurusan,
        ]);
        return redirect()->route('jurusan.create')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $request->validate([
            'nama_jurusan' => ['required', 'string', 'max:50', 'unique:tbl_jurusan,nama_jurusan,' . $id],
        ], [
            'nama_jurusan.required' => 'Nama jurusan wajib diisi',
            'nama_jurusan.unique' => 'Nama jurusan sudah digunakan',
        ]);

        $jurusan->update([
            'nama_jurusan' => $request->nama_jurusan,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}