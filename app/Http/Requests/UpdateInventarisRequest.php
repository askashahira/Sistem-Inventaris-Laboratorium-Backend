<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventarisRequest extends FormRequest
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
        $inventarisId = $this->route('inventaris')->id;

        return [
            'nama_alat' => 'sometimes|string|max:255',

            'kategori_id' => 'sometimes|nullable|exists:kategoris,id',

            'kondisi' => 'sometimes|in:Baik,Rusak Ringan,Rusak Berat,Dalam Perbaikan',

            'jumlah' => 'sometimes|integer|min:1',

            'lokasi' => 'sometimes|nullable|string|max:255',

            'deskripsi' => 'sometimes|nullable|string',

            'nomor_seri' => 'sometimes|nullable|string|max:255|unique:inventaris,nomor_seri,' . $inventarisId,

            'tanggal_pengadaan' => 'sometimes|nullable|date',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'kategori_id.exists' => 'Kategori tidak ditemukan.',

            'kondisi.in' => 'Kondisi tidak valid.',

            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah minimal 1.',

            'nomor_seri.unique' => 'Nomor seri sudah digunakan.',

            'tanggal_pengadaan.date' => 'Format tanggal pengadaan tidak valid.',
        ];
    }
}