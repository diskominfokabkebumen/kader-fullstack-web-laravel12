<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kecamatan;
use App\Models\Desa;
use Illuminate\Support\Facades\DB;

class RealDesaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Adimulyo' => 'Adikarto, Adiluhur, Adimulyo, Arjomulyo, Arjosari, Banyuroto, Bonjok, Candi Wulan, Caruban, Joho, Kemujan, Mangunharjo, Meles, Pekuwon, Sekarteja, Sidamukti, Sidamulyo, Sugihwaras, Tambakharjo, Tegalsari, Temanggal, Tepakyang, Wajasari',
            'Alian' => 'Bojongsari, Jatimulyo, Kalijaya, Kaliputih, Kalirancang, Kambangsari, Karangkembang, Karangtanjung, Kemangguhan, Krakal, Sawangan, Seliling, Surotrunan, Tanuharjo, Tlogowulung, Wonokromo',
            'Ambal' => 'Ambalkebrek, Ambalkliwonan, Ambalresmi, Ambarwinangun, Banjarsari, Benerkulon, Benerwetan, Blengorkulon, Blengorwetan, Dukuhrejasari, Entak, Gondanglegi, Kaibon, Kaibonpetangkuran, Kembangsawit, Kenayajayan, Kradenan, Lajer, Pagedangan, Pasarsenen, Peneket, Plempukankembaran, Prasutan, Pucangan, Sidareja, Sidoluhur, Sidomukti, Sidomulyo, Singosari, Sinungreja, Sumberjati, Surobayan',
            'Ayah' => 'Argopeni, Argosari, Ayah, Banjararjo, Bulurejo, Candirenggo, Demangsari, Jatijajar, Jintung, Kalibangkang, Kalipoh, Karangduwur, Kedungweru, Mangunweni, Pasir, Srati, Tlogosari, Watukelir',
            'Bonorowo' => 'Balorejo, Bonjokkidul, Bonjoklor, Bonorowo, Mrentul, Ngasinan, Patukrejo, Pujodadi, Rowosari, Sirnoboyo, Tlogorejo',
            'Buayan' => 'Adiwarno, Banyumudal, Buayan, Geblug, Jatiroto, Jladri, Jogomulyo, Karangbolong, Karangsari, Mergosono, Nogoraji, Pakuran, Purbowangi, Rangkah, Rogodadi, Rogodono, Semampir, Sikayu, Tugu, Wonodadi',
            'Buluspesantren' => 'Ambalkumolo, Ampih, Arjowinangun, Ayamputih, Banjurmukadan, Banjurpasar, Bocor, Brecong, Buluspesantren, Indrosari, Jogopaten, Kloposawit, Maduretno, Ranteringin, Sangubanyu, Setrojenar, Sidomoro, Tambakrejo, Tanjungrejo, Tanjungsari, Waluyo',
            'Gombong' => 'Banjarsari, Kalitengah, Kedungpuji, Kemukus, Klopogodo, Panjangsari, Patemon, Semanding, Semondo, Sidayu, Wero, Wonosigro, Gombong, Wonokriyo',
            'Karanganyar' => 'Candi, Giripurno, Grenggeng, Karangkemiri, Pohkumbang, Sidomulyo, Wonorejo, Jatiluhur, Karanganyar, Panjatan, Plarangan',
            'Karanggayam' => 'Binangun, Clapar, Ginandong, Giritirto, Glontor, Gunungsari, Kajoran, Kalibening, Kalirejo, Karanggayam, Karangmojo, Karangrejo, Karangtengah, Kebakalan, Logandu, Pagebangan, Penimbun, Selogiri, Wonotirto',
            'Karangsambung' => 'Banioro, Kaligending, Kalisana, Karangsambung, Kedungwaru, Langse, Pencil, Plumbon, Pujotirto, Seling, Tlepok, Totogan, Wadasmalang, Widoro',
            'Kebumen' => 'Adikarso, Argopeni, Bandung, Candimulyo, Candiwulan, Depokrejo, Gemeksekti, Gesikan, Jatisari, Jemur, Kalibagor, Kalijirek, Kalirejo, Karangsari, Kawedusan, Kembaran, Kutosari, Mengkowo, Muktirejo, Muktisari, Roworejo, Sumberadi, Tanahsari, Wonosari, Bumirejo, Kebumen, Panjer, Selang, Tamanwinangun',
            'Klirong' => 'Bendogarap, Bumiharjo, Dorowati, Gadungrejo, Gebangsari, Jatimalang, Jerukagung, Jogosimo, Kaliwungu, Karangglonggong, Kebadongan, Kedungsari, Kedungwinangun, Klegenrejo, Klegenwonosari, Klirong, Pandanlor, Podoluhur, Ranterejo, Sitirejo, Tambakagung, Tambakprogaten, Tanggulangin, Wotbuwono',
            'Kutowinangun' => 'Babadsari, Jlegiwinangun, Kaliputih, Karangsari, Korowelang, Kutowinangun, Kuwarisan, Lumbu, Lundong, Mekarsari, Mrinen, Pejagatan, Pekunden, Pesalakan, Tanjungmeru, Tanjungsari, Tanjungseto, Triwarno, Ungaran',
            'Kuwarasan' => 'Banjareja, Bendungan, Gandusari, Gumawang, Gunungmujil, Harjodowo, Jatimulya, Kalipurwo, Kamulyan, Kuwarasan, Kuwaru, Lemahduwur, Maduresa, Mangli, Ori, Pondokgebangsari, Purwodadi, Sawangan, Serut, Sidomukti, Tambaksari, Wonoyoso',
            'Mirit' => 'Karanggede, Kertodeso, Krubungan, Lembupurwo, Mangunranan, Mirit, Miritpetikusan, Ngabeyan, Patukgawemulyo, Patukrejomulyo, Pekutan, Rowo, Sarwogadung, Selotumpeng, Singoyudan, Sitibentar, Tlogodepok, Tlogopragoto, Wergonayan, Winong, Wirogaten, Wiromartan',
            'Padureso' => 'Balingasal, Kaligubuk, Kalijering, Merden, Padureso, Pejengkolan, Rahayu, Sendangdalem, Sidototo',
            'Pejagoan' => 'Aditirto, Jemur, Karangpoh, Kebagoran, Kebulusan, Kedawung, Kewayuhan, Logede, Pejagoan, Pengaringan, Peniron, Prigi, Watulawang',
            'Petanahan' => 'Ampelsari, Banjarwinangun, Grogolbeningsari, Grogolpenatus, Grujugan, Jagamertan, Jatimulyo, Karangduwur, Karanggadung, Karangrejo, Kebonsari, Kritig, Kuwangunan, Munggu, Nampudadi, Petanahan, Podourip, Sidomulyo, Tanjungsari, Tegalretno, Tresnorejo',
            'Prembun' => 'Bagung, Kabekelan, Kabuaran, Kedungbulus, Kedungwaru, Mulyosri, Pecarikan, Pesuningan, Prembun, Sembirkadipaten, Sidogede, Tersobo, Tunggalroso',
            'Poncowarno' => 'Blater, Jatipurus, Jembangan, Karangtengah, Kebapangan, Kedungdowo, Lerepkebumen, Poncowarno, Soka, Tegalrejo, Tirtomoyo',
            'Puring' => 'Arjowinangun, Banjarejo, Bumirejo, Kaleng, Kedalemankulon, Kedalemanwetan, Krandegan, Madurejo, Pasuruhan, Puliharjo, Purwoharjo, Purwosari, Sidobunder, Sidodadi, Sidoharjo, Sitiadi, Srusuhjurutengah, Surorejan, Tambakmulyo, Tukinggedong, Waluyorejo, Wetonkulon, Wetonwetan',
            'Rowokele' => 'Bumiagung, Giyanti, Jatiluhur, Kalisari, Kretek, Pringtutul, Redisari, Rowokele, Sukomulyo, Wagirpandan, Wonoharjo',
            'Sadang' => 'Cangkring, Kedunggong, Pucangan, Sadangkulon, Sadangwetan, Seboro, Wonosari',
            'Sempor' => 'Bejiruyung, Bonosari, Donorojo, Jatinegoro, Kalibeji, Kedungjati, Kedungwringin, Kenteng, Pekuncen, Sampang, Selokerto, Semali, Sempor, Sidoharum, Somagede, Tunjungseto',
            'Sruweng' => 'Condongcampur, Donosari, Giwangretno, Jabres, Karanggedang, Karangjambu, Karangpule, Karangsari, Kejawang, Klepusanggar, Menganti, Pakuran, Pandansari, Pengempon, Penusupan, Purwodeso, Sidoagung, Sidoharjo, Sruweng, Tanggeran, Trikarso'
        ];

        // Disable foreign keys to prevent errors if we truncate
        // Wait, we probably shouldn't truncate if there are existing Pasiens linked to Desas.
        // Let's just create missing ones.
        
        foreach ($data as $kecName => $desaList) {
            // Find or create kecamatan
            $kecamatan = Kecamatan::firstOrCreate(['nama' => $kecName], ['kode' => '']);
            
            $desas = explode(',', $desaList);
            foreach ($desas as $desaName) {
                $desaName = trim($desaName);
                if (!empty($desaName)) {
                    Desa::firstOrCreate([
                        'nama' => $desaName,
                        'kecamatan_id' => $kecamatan->id
                    ], [
                        'kode' => ''
                    ]);
                }
            }
        }
    }
}
