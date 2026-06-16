<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventarisRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nama_alat' => 'required|string|max:255',

            'kategori_id' => 'nullable|exists:kategoris,id',

            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat,Dalam Perbaikan',

            'jumlah' => 'required|integer|min:1',

            'lokasi' => 'nullable|string|max:255',

            'deskripsi' => 'nullable|string',

            'nomor_seri' => 'nullable|string|max:255|unique:inventaris,nomor_seri',

            'tanggal_pengadaan' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_alat.required' => 'Nama alat wajib diisi.',

            'kategori_id.exists' => 'Kategori tidak ditemukan.',

            'kondisi.required' => 'Kondisi wajib diisi.',
            'kondisi.in' => 'Kondisi tidak valid.',

            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal 1.',

            'nomor_seri.unique' => 'Nomor seri sudah digunakan.',

            'tanggal_pengadaan.date' => 'Format tanggal pengadaan tidak valid.',
        ];
    }
}