<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Program};
class DatabaseSeeder extends Seeder {
 public function run(): void {
 User::firstOrCreate(['email'=>'user@example.com'],['name'=>'Demo User','password'=>Hash::make('password')]);
 foreach(['Trade-in'=>'Tukar tambah perangkat lama.','Galaxy Premium'=>'Pilihan perangkat premium.','Promo'=>'Penawaran perangkat pilihan.'] as $nama=>$deskripsi) Program::firstOrCreate(['nama'=>$nama],['deskripsi'=>$deskripsi]);
 }
}
