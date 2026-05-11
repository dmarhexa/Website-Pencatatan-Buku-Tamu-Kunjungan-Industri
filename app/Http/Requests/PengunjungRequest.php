<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengunjungRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_pengunjung'   => ['required', 'string', 'max:100'],
            'instansi_asal'     => ['required', 'string', 'max:150'],
            'tanggal_kunjungan' => ['required', 'date'],
            'no_kontak'         => ['nullable', 'numeric', 'digits_between:10,15'],
            'jumlah_rombongan'  => ['required', 'integer', 'min:1', 'max:1000'],
            'tujuan_kunjungan'  => ['nullable', 'string', 'max:500'],
            'status'            => ['required', 'in:hadir,batal,pending'],
        ];
    }

    /**
     * Custom validation messages in Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nama_pengunjung.required'    => 'Nama pengunjung wajib diisi.',
            'nama_pengunjung.max'         => 'Nama pengunjung maksimal 100 karakter.',
            'instansi_asal.required'      => 'Instansi asal wajib diisi.',
            'instansi_asal.max'           => 'Nama instansi maksimal 150 karakter.',
            'tanggal_kunjungan.required'  => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date'      => 'Format tanggal tidak valid.',
            'no_kontak.numeric'           => 'Nomor kontak hanya boleh berisi angka.',
            'no_kontak.digits_between'    => 'Nomor kontak harus antara 10 hingga 15 digit.',
            'jumlah_rombongan.required'   => 'Jumlah rombongan wajib diisi.',
            'jumlah_rombongan.integer'    => 'Jumlah rombongan harus berupa angka.',
            'jumlah_rombongan.min'        => 'Jumlah rombongan minimal 1 orang.',
            'jumlah_rombongan.max'        => 'Jumlah rombongan maksimal 1000 orang.',
            'status.required'             => 'Status kunjungan wajib dipilih.',
            'status.in'                   => 'Status tidak valid.',
        ];
    }
}