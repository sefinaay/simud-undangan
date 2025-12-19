<?php

namespace App\Http\Controllers;

use App\Models\Undangan;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UndanganController extends Controller
{
   public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Ambil undangan user
        $undangans = Undangan::where('user_id', auth()->id())
            ->with(['dosens'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Data untuk stats
        $totalDosen = Dosen::where('status', 'aktif')->count();
        $totalUndanganTerkirim = Undangan::where('user_id', auth()->id())
            ->where('status', 'terkirim')
            ->count();

        // Undangan terkini (10 terakhir)
        $undanganTerkini = Undangan::where('user_id', auth()->id())
            ->with(['dosens'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function($undangan) {
                return (object)[
                    'judul' => $undangan->judul_acara,
                    'jenis_kegiatan' => $undangan->jenis_kegiatan,
                    'tanggal_acara' => $undangan->tanggal_acara,
                    'waktu_mulai' => $undangan->waktu_mulai,
                    'waktu_selesai' => $undangan->waktu_selesai,
                    'lokasi' => $undangan->tempat,
                    'jumlah_dosen' => $undangan->dosens->count(),
                    'status' => 'terkirim',
                    'dosen' => (object)['fakultas' => 'FILKOM']
                ];
            });

        // Undangan hari ini
        $undanganHariIni = Undangan::where('user_id', auth()->id())
            ->with(['dosens'])
            ->whereDate('tanggal_acara', Carbon::today())
            ->orderBy('waktu_mulai', 'asc')
            ->get()
            ->map(function($undangan) {
                return (object)[
                    'judul' => $undangan->judul_acara,
                    'waktu_mulai' => $undangan->waktu_mulai,
                    'jumlah_dosen' => $undangan->dosens->count(),
                    'dosen' => (object)['fakultas' => 'FILKOM']
                ];
            });

        return view('dashboard', compact(
            'undangans',
            'totalDosen',
            'totalUndanganTerkirim',
            'undanganTerkini',
            'undanganHariIni'
        ));
    }
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Ambil semua dosen aktif
        $dosens = Dosen::where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nip', 'nama', 'gelar_depan', 'gelar_belakang', 'email', 'no_hp', 'departemen', 'prodi']);

        return view('undangan.create', compact('dosens'));
    }

    public function preview(Request $request)
    {
        try {
            // Log untuk debugging
            Log::info('=== PREVIEW REQUEST START ===');
            Log::info('All Request Data:', $request->all());

            // Validasi data dengan pesan error yang jelas
            $validated = $request->validate([
                'judul_acara' => 'required|string|max:255',
                'tanggal_acara' => 'required|date',
                'waktu_mulai' => 'required',
                'tempat' => 'required|string|max:255',
                'jenis_kegiatan' => 'required|string|in:seminar,rapat,sidang,workshop',
                'nama_penanggungjawab' => 'required|string|max:255',
                'nim_penanggungjawab' => 'required|string|max:50',
                'deskripsi_acara' => 'nullable|string',
                'waktu_selesai' => 'nullable',
                'dosen_ids' => 'required|string',
            ], [
                'judul_acara.required' => 'Nama kegiatan wajib diisi',
                'tanggal_acara.required' => 'Tanggal acara wajib diisi',
                'waktu_mulai.required' => 'Waktu mulai wajib diisi',
                'tempat.required' => 'Tempat wajib diisi',
                'jenis_kegiatan.required' => 'Jenis kegiatan wajib diisi',
                'nama_penanggungjawab.required' => 'Nama penanggung jawab wajib diisi',
                'nim_penanggungjawab.required' => 'NIM penanggung jawab wajib diisi',
                'dosen_ids.required' => 'Pilih minimal 1 dosen',
            ]);

            Log::info('Validation passed');

            // Parse dosen_ids dari JSON string
            $dosenIdsRaw = $request->dosen_ids;
            Log::info('Dosen IDs Raw:', ['raw' => $dosenIdsRaw]);

            $dosenIds = json_decode($dosenIdsRaw, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                $jsonError = json_last_error_msg();
                Log::error('JSON decode error:', ['error' => $jsonError]);
                return response()->json([
                    'success' => false,
                    'message' => 'Format data dosen tidak valid: ' . $jsonError
                ], 400);
            }

            if (empty($dosenIds) || !is_array($dosenIds)) {
                Log::error('Dosen IDs empty or not array');
                return response()->json([
                    'success' => false,
                    'message' => 'Belum ada dosen yang dipilih'
                ], 400);
            }

            Log::info('Dosen IDs parsed:', ['ids' => $dosenIds]);

            // Ambil data dosen yang dipilih
            $dosens = Dosen::whereIn('id', $dosenIds)->get();
            Log::info('Dosens found:', ['count' => $dosens->count()]);

            if ($dosens->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada dosen yang ditemukan dengan ID yang dipilih'
                ], 404);
            }

            // Format tanggal Indonesia
            $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            try {
                $tanggalObj = Carbon::parse($validated['tanggal_acara']);
                $hariIndo = $hari[$tanggalObj->dayOfWeek];
                $bulanIndo = $bulan[$tanggalObj->month - 1];
                $tanggalFormatted = "$hariIndo, " . $tanggalObj->day . " $bulanIndo " . $tanggalObj->year;
                
                Log::info('Date formatted successfully:', ['formatted' => $tanggalFormatted]);
            } catch (\Exception $e) {
                Log::error('Date formatting error:', ['error' => $e->getMessage()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Format tanggal tidak valid'
                ], 400);
            }

            // Format waktu
            try {
                $waktuFormatted = date('H:i', strtotime($validated['waktu_mulai'])) . ' WIB';
                if (!empty($validated['waktu_selesai'])) {
                    $waktuFormatted .= ' - ' . date('H:i', strtotime($validated['waktu_selesai'])) . ' WIB';
                }
                Log::info('Time formatted successfully:', ['formatted' => $waktuFormatted]);
            } catch (\Exception $e) {
                Log::error('Time formatting error:', ['error' => $e->getMessage()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Format waktu tidak valid'
                ], 400);
            }

            // Generate nomor surat
            $nomorSurat = '1013/U/i.2/' . strtoupper($validated['jenis_kegiatan']) . '/FILKOM-UB/' . $tanggalObj->format('m/Y');
            Log::info('Nomor surat generated:', ['nomor' => $nomorSurat]);

            // Check if preview template exists
            $templatePath = resource_path('views/undangan/preview_template.blade.php');
            if (!file_exists($templatePath)) {
                Log::error('Preview template not found:', ['path' => $templatePath]);
                return response()->json([
                    'success' => false,
                    'message' => 'Template preview tidak ditemukan. File: undangan/preview_template.blade.php'
                ], 500);
            }

            // Render view preview
            try {
                $currentDate = Carbon::now()->locale('id')->translatedFormat('d F Y');
                
                $previewHtml = view('undangan.preview_template', [
                    'data' => $validated,
                    'dosens' => $dosens,
                    'tanggal_formatted' => $tanggalFormatted,
                    'waktu_formatted' => $waktuFormatted,
                    'nomor_surat' => $nomorSurat,
                    'current_date' => $currentDate
                ])->render();

                Log::info('Preview HTML generated successfully');
                Log::info('=== PREVIEW REQUEST END SUCCESS ===');

                return response()->json([
                    'success' => true,
                    'preview' => $previewHtml
                ]);

            } catch (\Exception $e) {
                Log::error('View rendering error:', [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat preview: ' . $e->getMessage()
                ], 500);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error in preview:', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('=== PREVIEW REQUEST END ERROR ===');
            Log::error('Unexpected error in preview:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        // Start transaction
        DB::beginTransaction();
        
        try {
            Log::info('=== STORE REQUEST START ===');
            Log::info('Store Request Data:', $request->all());
            Log::info('User ID:', ['user_id' => auth()->id()]);

            // Validasi data
            $validated = $request->validate([
                'judul_acara' => 'required|string|max:255',
                'tanggal_acara' => 'required|date',
                'waktu_mulai' => 'required',
                'tempat' => 'required|string|max:255',
                'jenis_kegiatan' => 'required|string|in:seminar,rapat,sidang,workshop',
                'nama_penanggungjawab' => 'required|string|max:255',
                'nim_penanggungjawab' => 'required|string|max:50',
                'deskripsi_acara' => 'nullable|string',
                'waktu_selesai' => 'nullable',
                'dosen_ids' => 'required|string',
            ], [
                'judul_acara.required' => 'Nama kegiatan wajib diisi',
                'tanggal_acara.required' => 'Tanggal acara wajib diisi',
                'waktu_mulai.required' => 'Waktu mulai wajib diisi',
                'tempat.required' => 'Tempat wajib diisi',
                'jenis_kegiatan.required' => 'Jenis kegiatan wajib diisi',
                'nama_penanggungjawab.required' => 'Nama penanggung jawab wajib diisi',
                'nim_penanggungjawab.required' => 'NIM penanggung jawab wajib diisi',
                'dosen_ids.required' => 'Pilih minimal 1 dosen',
            ]);

            Log::info('Validation passed');

            // Parse dosen_ids dari JSON string
            $dosenIds = json_decode($request->dosen_ids, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('JSON decode error:', ['error' => json_last_error_msg()]);
                DB::rollBack();
                return back()
                    ->withErrors(['dosen_ids' => 'Format data dosen tidak valid'])
                    ->withInput();
            }

            if (empty($dosenIds) || !is_array($dosenIds)) {
                Log::error('Dosen IDs empty or not array');
                DB::rollBack();
                return back()
                    ->withErrors(['dosen_ids' => 'Belum ada dosen yang dipilih'])
                    ->withInput();
            }

            Log::info('Dosen IDs parsed:', ['ids' => $dosenIds, 'count' => count($dosenIds)]);

            // Ambil data dosen yang dipilih
            $dosens = Dosen::whereIn('id', $dosenIds)->get();
            Log::info('Dosens retrieved:', ['count' => $dosens->count()]);

            if ($dosens->isEmpty()) {
                Log::error('No dosens found with given IDs');
                DB::rollBack();
                return back()
                    ->withErrors(['dosen_ids' => 'Tidak ada dosen yang ditemukan dengan ID yang dipilih'])
                    ->withInput();
            }

            // Generate nomor surat
            $tanggalObj = Carbon::parse($validated['tanggal_acara']);
            $nomorSurat = '1013/U/i.2/' . strtoupper($validated['jenis_kegiatan']) . '/FILKOM-UB/' . $tanggalObj->format('m/Y');
            Log::info('Nomor surat:', ['nomor' => $nomorSurat]);

            // Format tanggal Indonesia untuk konten
            $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $hariIndo = $hari[$tanggalObj->dayOfWeek];
            $bulanIndo = $bulan[$tanggalObj->month - 1];
            $tanggalFormatted = "$hariIndo, " . $tanggalObj->day . " $bulanIndo " . $tanggalObj->year;

            // Format waktu
            $waktuFormatted = date('H:i', strtotime($validated['waktu_mulai'])) . ' WIB';
            if (!empty($validated['waktu_selesai'])) {
                $waktuFormatted .= ' - ' . date('H:i', strtotime($validated['waktu_selesai'])) . ' WIB';
            }

            // Generate konten undangan
            $currentDate = Carbon::now()->locale('id')->translatedFormat('d F Y');
            
            $kontenHtml = view('undangan.preview_template', [
                'data' => $validated,
                'dosens' => $dosens,
                'tanggal_formatted' => $tanggalFormatted,
                'waktu_formatted' => $waktuFormatted,
                'nomor_surat' => $nomorSurat,
                'current_date' => $currentDate
            ])->render();

            Log::info('Konten HTML generated');

            // Prepare data untuk insert
            $undanganData = [
                'user_id' => auth()->id(),
                'judul_acara' => $validated['judul_acara'],
                'jenis_kegiatan' => $validated['jenis_kegiatan'],
                'tanggal_acara' => $validated['tanggal_acara'],
                'waktu_mulai' => $validated['waktu_mulai'],
                'waktu_selesai' => $validated['waktu_selesai'],
                'tempat' => $validated['tempat'],
                'deskripsi_acara' => $validated['deskripsi_acara'],
                'nama_penanggungjawab' => $validated['nama_penanggungjawab'],
                'nim_penanggungjawab' => $validated['nim_penanggungjawab'],
                'nomor_surat' => $nomorSurat,
                'konten_undangan' => $kontenHtml,
                'status' => 'terkirim',
                'tanggal_kirim' => now(),
            ];

            Log::info('Attempting to create undangan with data:', $undanganData);

            // Buat undangan
            $undangan = Undangan::create($undanganData);

            if (!$undangan) {
                Log::error('Failed to create undangan - create returned null/false');
                DB::rollBack();
                return back()
                    ->with('error', 'Gagal menyimpan undangan ke database')
                    ->withInput();
            }

            Log::info('Undangan created successfully:', ['id' => $undangan->id]);

            // Attach dosen ke undangan dengan status terkirim
            $dosenData = [];
            $currentTime = now();
            
            foreach ($dosenIds as $dosenId) {
                $dosenData[$dosenId] = [
                    'status_kirim' => 'terkirim',
                    'metode_kirim' => 'dashboard',
                    'waktu_kirim' => $currentTime,
                    'created_at' => $currentTime,
                    'updated_at' => $currentTime,
                ];
            }

            Log::info('Attaching dosens to undangan:', ['dosen_data' => $dosenData]);

            $undangan->dosens()->attach($dosenData);

            Log::info('Dosens attached successfully');

            // Commit transaction
            DB::commit();

            Log::info('=== STORE REQUEST END SUCCESS ===');
            Log::info('Undangan ID:', ['id' => $undangan->id]);
            Log::info('Total dosen attached:', ['count' => count($dosenIds)]);

            return redirect()
                ->route('undangan.index')
                ->with('success', '✅ Undangan berhasil dikirim ke ' . count($dosenIds) . ' dosen! (ID: ' . $undangan->id . ')');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Validation error in store:', ['errors' => $e->errors()]);
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', '❌ Validasi gagal. Periksa kembali data yang diisi.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('=== STORE REQUEST END ERROR ===');
            Log::error('Store error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->with('error', '❌ Terjadi kesalahan saat menyimpan undangan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function kirim($id)
    {
        try {
            $undangan = Undangan::with('dosens')
                ->where('user_id', auth()->id())
                ->where('status', 'draft')
                ->findOrFail($id);

            // Update status undangan
            $undangan->update([
                'status' => 'terkirim',
                'tanggal_kirim' => now(),
            ]);

            // Update pivot table untuk setiap dosen
            $currentTime = now();
            foreach ($undangan->dosens as $dosen) {
                $undangan->dosens()->updateExistingPivot($dosen->id, [
                    'status_kirim' => 'terkirim',
                    'metode_kirim' => 'dashboard',
                    'waktu_kirim' => $currentTime,
                ]);
            }

            return redirect()
                ->route('undangan.index')
                ->with('success', '✅ Undangan berhasil dikirim ke ' . $undangan->dosens->count() . ' dosen.');

        } catch (\Exception $e) {
            Log::error('Error sending undangan: ' . $e->getMessage());
            return back()
                ->with('error', '❌ Terjadi kesalahan saat mengirim undangan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $undangan = Undangan::where('user_id', auth()->id())
                ->findOrFail($id);

            $undangan->dosens()->detach();
            $undangan->delete();

            return redirect()
                ->route('undangan.index')
                ->with('success', '✅ Undangan berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting undangan: ' . $e->getMessage());
            return back()
                ->with('error', '❌ Terjadi kesalahan saat menghapus undangan: ' . $e->getMessage());
        }
    }
}