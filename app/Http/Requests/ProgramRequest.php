<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class ProgramRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { return ['nama'=>'required|string|max:255','deskripsi'=>'required|string|max:2000']; }
 public function messages(): array { return ['nama.required'=>'Nama wajib diisi.','deskripsi.required'=>'Deskripsi wajib diisi.','nama.max'=>'Nama maksimal 255 karakter.','deskripsi.max'=>'Deskripsi maksimal 2000 karakter.']; }
}
