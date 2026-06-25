<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use App\Models\Jurusan;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::with(['relasiJurusan', 'relasiProdi'])->get();
        return view('admin/mahasiswa/index', compact('mahasiswa'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();

        return view(
            'admin.mahasiswa.create',
            compact('jurusan')
        );
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|digits:10|numeric|unique:tbl_mahasiswa,nim',
            'nama_lengkap' => 'required|string|min:3|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:60',
            'tgl_lahir' => 'required|date|before:today',
            'alamat' => 'required|string|max:200',
            'email' => 'required|email|max:50|unique:tbl_mahasiswa,email',
            'no_hp' => 'required|regex:/^[0-9]{10,12}$/',
            'jurusan_id' => 'required|exists:tbl_jurusan,id',
            'prodi_id'   => 'required|exists:tbl_prodi,id',

            // VALIDASI FOTO
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',

        ], [
            'nim.required' => 'NIM wajib diisi',
            'nim.digits' => 'NIM harus 10 digit angka',
            'nim.unique' => 'NIM sudah digunakan',

            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'nama_lengkap.min' => 'Nama minimal 3 karakter',

            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',

            'tgl_lahir.before' => 'Tanggal lahir tidak boleh di masa depan',

            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',

            'no_hp.required' => 'No HP wajib diisi',
            'no_hp.regex' => 'No HP harus 10-12 digit angka',

            'jurusan_id.exists' => 'Jurusan yang dipilih tidak valid',
            'prodi_id.exists' => 'Prodi yang dipilih tidak valid',

            // PESAN FOTO
            'foto.required' => 'Foto wajib diupload',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format foto harus jpg, jpeg, atau png',
            'foto.max' => 'Ukuran foto maksimal 2MB',
        ]);

        // SIMPAN DATA SATU-SATU
        $mahasiswa = new Mahasiswa();

        $mahasiswa->nim = $validated['nim'];
        $mahasiswa->nama_lengkap = $validated['nama_lengkap'];
        $mahasiswa->jenis_kelamin = $validated['jenis_kelamin'];
        $mahasiswa->tempat_lahir = $validated['tempat_lahir'];
        $mahasiswa->tgl_lahir = $validated['tgl_lahir'];
        $mahasiswa->alamat = $validated['alamat'];
        $mahasiswa->email = $validated['email'];
        $mahasiswa->no_hp = $validated['no_hp'];
        $mahasiswa->jurusan_id = $validated['jurusan_id'];
        $mahasiswa->prodi_id = $validated['prodi_id'];

        // UPLOAD FOTO KE STORAGE
        if ($request->hasFile('foto')) {

            $path = $request->file('foto')
                            ->store('mahasiswa', 'public');

            // simpan path foto ke database
            $mahasiswa->foto = $path;
        }

        $mahasiswa->save();

        return redirect()->route('mahasiswa.create')
            ->with('success', 'Data berhasil ditambahkan');
    }
    public function getProdi($jurusanId)
    {
        $prodi = Prodi::where(
            'jurusan_id',
            $jurusanId
        )
        ->orderBy('nama_prodi')
        ->get([
            'id',
            'nama_prodi'
        ]);

        return response()->json($prodi);
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::with([
            'relasiJurusan',
            'relasiProdi'
        ])->findOrFail($id);

        return response()->json($mahasiswa);
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $jurusan = Jurusan::all();

        $prodi = Prodi::where(
            'jurusan_id',
            $mahasiswa->jurusan_id
        )->get();

        return view(
            'admin.mahasiswa.edit',
            compact(
                'mahasiswa',
                'jurusan',
                'prodi'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nim' => ['required', 'digits:10', 'numeric', Rule::unique('tbl_mahasiswa', 'nim')->ignore($mahasiswa->id)],
            'nama_lengkap' => 'required|string|min:3|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:60',
            'tgl_lahir' => 'required|date|before:today',
            'alamat' => 'required|string|max:200',
            'email' => ['required','email', 'max:50', Rule::unique('tbl_mahasiswa', 'email')->ignore($mahasiswa->id)],
            'no_hp'=> 'required|regex:/^[0-9]{10,12}$/',
            'jurusan_id' => 'required|exists:tbl_jurusan,id',
            'prodi_id'   => 'required|exists:tbl_prodi,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        //update satu-satu
        $mahasiswa->nim = $validated['nim'];
        $mahasiswa->nama_lengkap = $validated['nama_lengkap'];
        $mahasiswa->jenis_kelamin = $validated['jenis_kelamin'];
        $mahasiswa->tempat_lahir = $validated['tempat_lahir'];
        $mahasiswa->tgl_lahir = $validated['tgl_lahir'];
        $mahasiswa->alamat = $validated['alamat'];
        $mahasiswa->email = $validated['email'];
        $mahasiswa->no_hp = $validated['no_hp'];
        $mahasiswa->jurusan_id = $validated['jurusan_id'];
        $mahasiswa->prodi_id = $validated['prodi_id'];

        // JIKA ADA FOTO BARU
        if ($request->hasFile('foto')) {

            // hapus foto lama
            if ($mahasiswa->foto &&
                Storage::disk('public')->exists($mahasiswa->foto)) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            // upload foto baru
            $path = $request->file('foto')
                            ->store('mahasiswa', 'public');
            // simpan path foto
            $mahasiswa->foto = $path;
        }
        
        $mahasiswa->save();
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}