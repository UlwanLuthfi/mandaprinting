<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DesignGuide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController extends Controller
{
    public function index(): View
    {
        return view('admin.guides', [
            'guides' => DesignGuide::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'urutan' => ['required', 'integer', 'min:1'],
                'judul' => ['required', 'string', 'max:150'],
                'konten' => ['required', 'string', 'max:1000'],
            ],
            [
                'urutan.required' => 'Nomor urut wajib diisi.',
                'judul.required' => 'Judul panduan wajib diisi.',
                'konten.required' => 'Isi panduan wajib diisi.',
            ],
        );

        DesignGuide::query()->create([
            'sort_order' => (int) $validated['urutan'],
            'title' => trim($validated['judul']),
            'content' => trim($validated['konten']),
        ]);

        return redirect()->route('admin.guides.index')
            ->with('status', 'Panduan file desain baru berhasil ditambahkan.');
    }

    public function update(Request $request, DesignGuide $guide): RedirectResponse
    {
        $validated = $request->validate(
            [
                'urutan' => ['required', 'integer', 'min:1'],
                'judul' => ['required', 'string', 'max:150'],
                'konten' => ['required', 'string', 'max:1000'],
            ],
            [
                'urutan.required' => 'Nomor urut wajib diisi.',
                'judul.required' => 'Judul panduan wajib diisi.',
                'konten.required' => 'Isi panduan wajib diisi.',
            ],
        );

        $guide->update([
            'sort_order' => (int) $validated['urutan'],
            'title' => trim($validated['judul']),
            'content' => trim($validated['konten']),
        ]);

        return redirect()->route('admin.guides.index')
            ->with('status', 'Panduan file desain berhasil diperbarui.');
    }

    public function destroy(DesignGuide $guide): RedirectResponse
    {
        $guide->delete();

        return redirect()->route('admin.guides.index')
            ->with('status', 'Item panduan berhasil dihapus.');
    }
}
