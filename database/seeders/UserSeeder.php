<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

//seeder //role //akun //login
class UserSeeder extends Seeder
{
    public static function alumniDaftar(): array
    {
        return [
            ['name' => 'Muhamad Fedliansyah Ilham', 'username' => 'muhamad.fedliansyah', 'email' => 'muhamadfedliansyahilham@smkwikrama.sch.id'],
            ['name' => 'Dimas Hadi Syandana', 'username' => 'dimas.hadi', 'email' => 'dimashadisyandana@smkwikrama.sch.id'],
            ['name' => 'Raffasya Javas Niscala Widjaja', 'username' => 'raffasya.javas', 'email' => 'raffasyajavasniscalawidjaja@smkwikrama.sch.id'],
            ['name' => 'Muhamad Rafi Aenal Yakin', 'username' => 'muhamad.rafi', 'email' => 'muhamadrafiaenalyakin@smkwikrama.sch.id'],
            ['name' => 'Cendikia Prananta Ardian', 'username' => 'cendikia.prananta', 'email' => 'cendikiapranantaardian@smkwikrama.sch.id'],
            ['name' => 'Ahmad Rhezki Prasetya', 'username' => 'ahmad.rhezki', 'email' => 'ahmadrhezkiprasetya@smkwikrama.sch.id'],
            ['name' => 'Maulana Ibrahim Hadad', 'username' => 'maulana.ibrahim', 'email' => 'maulanaibrahimhadad@smkwikrama.sch.id'],
            ['name' => 'Rafli Halomoan', 'username' => 'rafli.halomoan', 'email' => 'raflihalomoan@smkwikrama.sch.id'],
            ['name' => 'Mochammad Hifzhi Syaukani', 'username' => 'mochammad.hifzhi', 'email' => 'mochammadhifzhisyaukani@smkwikrama.sch.id'],
            ['name' => 'Nandio Difanusantara Maftuh', 'username' => 'nandio.difanusantara', 'email' => 'nandiodifanusantaramaftuh@smkwikrama.sch.id'],
            ['name' => 'Eka Nurfitria Septiani', 'username' => 'eka.nurfitria', 'email' => 'ekanurfitriaseptiani@smkwikrama.sch.id'],
            ['name' => 'Prabu Alexandria Ardev', 'username' => 'prabu.alexandria', 'email' => 'prabualexandriaardev@smkwikrama.sch.id'],
            ['name' => 'Moh. Khanapi', 'username' => 'moh.khanapi', 'email' => 'mohkhanapi@smkwikrama.sch.id'],
            ['name' => 'Faiz Alin Nuha', 'username' => 'faiz.alin', 'email' => 'faizalinnuha@smkwikrama.sch.id'],
            ['name' => 'Alfira Ramadhani', 'username' => 'alfira.ramadhani', 'email' => 'alfiraramadhani@smkwikrama.sch.id'],
            ['name' => 'Abdurrafi Firlan Putra', 'username' => 'abdurrafi.firlan', 'email' => 'abdurrafifirlanputra@smkwikrama.sch.id'],
            ['name' => 'Nadirat Rakha Hafidzan', 'username' => 'nadirat.rakha', 'email' => 'nadiratrakhahafidzan@smkwikrama.sch.id'],
            ['name' => 'Hannan Azizie Muharyo', 'username' => 'hannan.azizie', 'email' => 'hannanaziziemuharyo@smkwikrama.sch.id'],
            ['name' => 'Muhammad Agha', 'username' => 'muhammad.agha', 'email' => 'muhammadagha@smkwikrama.sch.id'],
            ['name' => 'Richou Alberto Gani', 'username' => 'richou.alberto', 'email' => 'richoualbertogani@smkwikrama.sch.id'],
            ['name' => 'Ihsan Mubina', 'username' => 'ihsan.mubina', 'email' => 'ihsanmubina@smkwikrama.sch.id'],
            ['name' => 'Aina Azani Prasanti', 'username' => 'aina.azani', 'email' => 'ainaazaniprasanti@smkwikrama.sch.id'],
            ['name' => 'Yazid Diansyah', 'username' => 'yazid.diansyah', 'email' => 'yaziddiansyah@smkwikrama.sch.id'],
            ['name' => 'Shofia Kamilah Wahyudi', 'username' => 'shofia.kamilah', 'email' => 'shofiakamilahwahyudi@smkwikrama.sch.id'],
            ['name' => 'Dyaza Iftikhar Amriel', 'username' => 'dyaza.iftikhar', 'email' => 'dyazaiftikharamriel@smkwikrama.sch.id'],
            ['name' => 'Achiera Qanita Fasyqila', 'username' => 'achiera.qanita', 'email' => 'achieraqanitafasyqila@smkwikrama.sch.id'],
            ['name' => 'Franda Green Aurora', 'username' => 'franda.green', 'email' => 'frandagreenaurora@smkwikrama.sch.id'],
            ['name' => 'Muhamad Iqbal Ramadan', 'username' => 'muhamad.iqbal', 'email' => 'muhamadiqbalramadan@smkwikrama.sch.id'],
            ['name' => 'Ahmad Adjie Megananda', 'username' => 'ahmad.adjie', 'email' => 'ahmadadjiemegananda@smkwikrama.sch.id'],
            ['name' => 'Albertus Pandu Wiyanto', 'username' => 'albertus.pandu', 'email' => 'albertuspanduwiyanto@smkwikrama.sch.id'],
            ['name' => 'Manu Caimpiyana Bhimasena', 'username' => 'manu.caimpiyana', 'email' => 'manucaimpiyanabhimasena@smkwikrama.sch.id'],
            ['name' => 'Nara Andra Tyaga', 'username' => 'nara.andra', 'email' => 'naraandratyaga@smkwikrama.sch.id'],
            ['name' => 'Daniyal Hafiidz Prasetyo', 'username' => 'daniyal.hafiidz', 'email' => 'daniyalhafiidzprasetyo@smkwikrama.sch.id'],
            ['name' => 'Muhammad Gerrard Habibie', 'username' => 'muhammad.gerrard', 'email' => 'muhammadgerrardhabibie@smkwikrama.sch.id'],
            ['name' => 'Audrico Keena Setiadi', 'username' => 'audrico.keena', 'email' => 'audricokeenasetiadi@smkwikrama.sch.id'],
            ['name' => 'Muhamad Rafly Ramadani', 'username' => 'muhamad.rafly', 'email' => 'muhamadraflyramadani@smkwikrama.sch.id'],
        ];
    }

    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Sekolah',
                'email' => 'admin@jejakalumni.test',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        $passwordAlumni = Hash::make('password123');

        foreach (self::alumniDaftar() as $row) {
            User::updateOrCreate(
                ['username' => $row['username']],
                [
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'password' => $passwordAlumni,
                    'role' => 'alumni',
                ]
            );
        }
    }
}
