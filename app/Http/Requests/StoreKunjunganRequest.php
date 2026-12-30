<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreKunjunganRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pemeriksaans' => 'required|array|min:1',
            'pemeriksaans.*.nik' => 'required|string|exists:pasiens,nik',
            'pemeriksaans.*.tanggal_pemeriksaan' => 'required|date|before_or_equal:today',
            'pemeriksaans.*.berat_badan' => 'required|numeric',
            'pemeriksaans.*.tinggi_badan' => 'required|numeric',
            'pemeriksaans.*.dapat_pmt' => 'nullable|boolean',
            'pemeriksaans.*.dapat_vitamin' => 'nullable|boolean',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'pemeriksaans.required' => 'Payload harus berupa array pemeriksaans.',
            'pemeriksaans.min' => 'Minimal harus ada 1 data pemeriksaan yang dikirim.',
            'pemeriksaans.*.nik.required' => 'NIK Pasien wajib diisi.',
            'pemeriksaans.*.nik.exists' => 'Terdapat data NIK pasien yang tidak ditemukan di sistem.',
            'pemeriksaans.*.posyandu_id.required' => 'Posyandu asal wajib dipilih.',
            'pemeriksaans.*.posyandu_id.exists' => 'Posyandu yang dipilih tidak valid.',
            'pemeriksaans.*.tanggal_pemeriksaan.required' => 'Tanggal pemeriksaan wajib disertakan (penting untuk sync offline).',
            'pemeriksaans.*.tanggal_pemeriksaan.date' => 'Format tanggal tidak valid.',
            'pemeriksaans.*.tanggal_pemeriksaan.before_or_equal' => 'Tanggal pemeriksaan tidak boleh mendahului hari ini.',
            'pemeriksaans.*.berat_badan.required' => 'Berat badan wajib diisi.',
            'pemeriksaans.*.berat_badan.numeric' => 'Berat badan harus berupa angka.',
            'pemeriksaans.*.tinggi_badan.required' => 'Tinggi badan wajib diisi.',
            'pemeriksaans.*.tinggi_badan.numeric' => 'Tinggi badan harus berupa angka.',
            'pemeriksaans.*.dapat_pmt.boolean' => 'Format isian PMT tidak sesuai.',
            'pemeriksaans.*.dapat_vitamin.boolean' => 'Format isian Vitamin tidak sesuai.',
        ];
    }
}
