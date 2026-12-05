<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class Ase12ExamSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = User::where('role', 'dosen')->orderBy('id')->firstOrFail();

        $exam = Exam::firstOrCreate(
            ['code' => 'UAS-ASE12'],
            [
                'name'             => 'UAS ASE12 — Pemrograman Web (PHP)',
                'duration_minutes' => 120,
                'is_active'        => true,
                'created_by'       => $dosen->id,
            ]
        );

        foreach ($this->questions() as $question) {
            Question::updateOrCreate(
                ['exam_id' => $exam->id, 'number' => $question['number']],
                array_merge($question, ['exam_id' => $exam->id])
            );
        }
    }

    private function questions(): array
    {
        return [
            // ═══ BAGIAN A — TEORI ═══
            [
                'number'        => 1,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Apa perbedaan utama operator == dan === di PHP?',
                'options'       => [
                    'A' => '== membandingkan nilai dan tipe data, === hanya membandingkan nilai',
                    'B' => '== hanya membandingkan nilai, === membandingkan nilai sekaligus tipe data',
                    'C' => 'Keduanya identik, hanya berbeda penulisan',
                    'D' => '== khusus untuk angka, === khusus untuk teks',
                ],
                'answer_key'    => 'B',
                'points'        => 5,
            ],
            [
                'number'        => 2,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Berapa hasil dari 10 % 3?',
                'options'       => [
                    'A' => '0',
                    'B' => '1',
                    'C' => '3',
                    'D' => '3.33',
                ],
                'answer_key'    => 'B',
                'points'        => 5,
            ],
            [
                'number'        => 3,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Tipe data hasil dari (int) "25" adalah…',
                'options'       => [
                    'A' => 'string',
                    'B' => 'boolean',
                    'C' => 'integer',
                    'D' => 'array',
                ],
                'answer_key'    => 'C',
                'points'        => 5,
            ],
            [
                'number'        => 4,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Manakah penulisan variabel PHP yang benar?',
                'options'       => [
                    'A' => 'var nama = "Anas";',
                    'B' => '$nama = "Anas";',
                    'C' => 'nama := "Anas";',
                    'D' => 'let nama = "Anas";',
                ],
                'answer_key'    => 'B',
                'points'        => 5,
            ],
            [
                'number'        => 5,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Struktur perulangan yang paling tepat digunakan jika jumlah perulangan sudah diketahui pasti adalah…',
                'options'       => [
                    'A' => 'for',
                    'B' => 'switch',
                    'C' => 'if',
                    'D' => 'echo',
                ],
                'answer_key'    => 'A',
                'points'        => 5,
            ],
            [
                'number'        => 6,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Fungsi PHP untuk menghitung jumlah elemen array adalah…',
                'options'       => [
                    'A' => 'size()',
                    'B' => 'length()',
                    'C' => 'count()',
                    'D' => 'total()',
                ],
                'answer_key'    => 'C',
                'points'        => 5,
            ],
            [
                'number'        => 7,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Fungsi yang membuang nilai duplikat pada array adalah…',
                'options'       => [
                    'A' => 'array_unique()',
                    'B' => 'array_diff()',
                    'C' => 'array_filter()',
                    'D' => 'array_merge()',
                ],
                'answer_key'    => 'A',
                'points'        => 5,
            ],
            [
                'number'        => 8,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Fungsi untuk mengurutkan array associative berdasarkan value sambil mempertahankan key adalah…',
                'options'       => [
                    'A' => 'sort()',
                    'B' => 'rsort()',
                    'C' => 'asort()',
                    'D' => 'ksort()',
                ],
                'answer_key'    => 'C',
                'points'        => 5,
            ],
            [
                'number'        => 9,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Apa fungsi keyword break di dalam perulangan?',
                'options'       => [
                    'A' => 'Melewati iterasi saat ini lalu lanjut ke iterasi berikutnya',
                    'B' => 'Menghentikan perulangan',
                    'C' => 'Mengulang perulangan dari awal',
                    'D' => 'Menghentikan seluruh program',
                ],
                'answer_key'    => 'B',
                'points'        => 5,
            ],
            [
                'number'        => 10,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Apa output dari echo "Halo" . " " . "Dunia";',
                'options'       => [
                    'A' => 'HaloDunia',
                    'B' => 'Halo Dunia',
                    'C' => 'Halo + Dunia',
                    'D' => 'Error',
                ],
                'answer_key'    => 'B',
                'points'        => 5,
            ],
            [
                'number'        => 11,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Apa perbedaan parameter dan argumen pada function?',
                'options'       => [
                    'A' => 'Keduanya sama saja',
                    'B' => 'Parameter adalah nilai yang dikirim saat memanggil function, argumen adalah variabel pada definisi',
                    'C' => 'Parameter dideklarasikan pada definisi function, argumen adalah nilai yang dikirim saat pemanggilan',
                    'D' => 'Parameter hanya berlaku untuk tipe angka',
                ],
                'answer_key'    => 'C',
                'points'        => 5,
            ],
            [
                'number'        => 12,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => <<<'TXT'
Perhatikan function berikut!

function hitung($a, $b = 10) {
    return $a + $b;
}

Berapa hasil dari hitung(5)?
TXT,
                'options'       => [
                    'A' => '5',
                    'B' => '10',
                    'C' => '15',
                    'D' => 'Error karena parameter kedua kosong',
                ],
                'answer_key'    => 'C',
                'points'        => 5,
            ],
            [
                'number'        => 13,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Bagaimana cara mengakses nilai "Anas" pada array $mhs = ["nama" => "Anas", "nim" => "12"]?',
                'options'       => [
                    'A' => '$mhs[0]',
                    'B' => '$mhs["nama"]',
                    'C' => '$mhs->nama',
                    'D' => '$mhs[1]',
                ],
                'answer_key'    => 'B',
                'points'        => 5,
            ],
            [
                'number'        => 14,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Kapan perulangan while paling tepat digunakan?',
                'options'       => [
                    'A' => 'Saat jumlah data sudah diketahui pasti',
                    'B' => 'Saat jumlah data belum diketahui dan ada kondisi berhenti',
                    'C' => 'Hanya untuk mencetak HTML',
                    'D' => 'Saat ingin mendeklarasikan function',
                ],
                'answer_key'    => 'B',
                'points'        => 5,
            ],
            [
                'number'        => 15,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Ciri utama algoritma counting sort adalah…',
                'options'       => [
                    'A' => 'Membandingkan pasangan bertetangga lalu menukar',
                    'B' => 'Menghitung frekuensi setiap nilai lalu menyusun ulang array',
                    'C' => 'Menyisipkan elemen ke posisi yang tepat',
                    'D' => 'Memilih nilai maksimum lalu menukar ke kanan',
                ],
                'answer_key'    => 'B',
                'points'        => 5,
            ],
            [
                'number'        => 16,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Kompleksitas waktu terburuk dari bubble sort adalah…',
                'options'       => [
                    'A' => 'O(n)',
                    'B' => 'O(n log n)',
                    'C' => 'O(n²)',
                    'D' => 'O(n + k)',
                ],
                'answer_key'    => 'C',
                'points'        => 5,
            ],
            [
                'number'        => 17,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Apa yang terjadi jika fungsi rekursif tidak memiliki kasus dasar (base case)?',
                'options'       => [
                    'A' => 'PHP otomatis menambahkan kasus dasar',
                    'B' => 'Fungsi terus memanggil dirinya sendiri sampai memori habis',
                    'C' => 'Fungsi mengembalikan nilai 0',
                    'D' => 'Fungsi berubah menjadi perulangan',
                ],
                'answer_key'    => 'B',
                'points'        => 5,
            ],
            [
                'number'        => 18,
                'section'       => 'teori',
                'type'          => 'pilihan_ganda',
                'question_text' => 'Pada abstract class Mesin terdapat abstract public function jalankan(); Apa kewajiban kelas turunan?',
                'options'       => [
                    'A' => 'Wajib mengimplementasikan method jalankan()',
                    'B' => 'Boleh mengabaikan method abstrak',
                    'C' => 'Otomatis membuat objek saat new',
                    'D' => 'Method abstrak hanya boleh berisi return',
                ],
                'answer_key'    => 'A',
                'points'        => 5,
            ],

            // ═══ BAGIAN B — LOGIKA ═══
            [
                'number'        => 19,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => <<<'TXT'
Perhatikan kode berikut!

$nilai = [80, 75, 90];
$total = 0;

foreach ($nilai as $n) {
    $total += $n;
}

echo $total;

Apa output yang dihasilkan?
TXT,
                'answer_key'    => <<<'TXT'
Output: 245. Perulangan foreach menjumlahkan 80 + 75 + 90 sehingga total = 245.
TXT,
                'keywords'      => ['245'],
                'points'        => 5,
            ],
            [
                'number'        => 20,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => <<<'TXT'
Perhatikan kode berikut!

for ($i = 1; $i <= 5; $i++) {
    if ($i == 3) {
        continue;
    }
    echo $i . " ";
}

Apa output yang dihasilkan?
TXT,
                'answer_key'    => <<<'TXT'
Output: 1 2 4 5. Angka 3 dilewati karena continue melanjutkan ke iterasi berikutnya.
TXT,
                'keywords'      => ['1 2 4 5'],
                'points'        => 5,
            ],
            [
                'number'        => 21,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => <<<'TXT'
Perhatikan kode berikut!

$buah = ["Apel", "Jeruk", "Mangga"];
unset($buah[1]);
echo count($buah);
print_r(array_values($buah));

Berapa hasil count($buah) dan bagaimana indeks array setelah array_values()?
TXT,
                'answer_key'    => <<<'TXT'
count = 2. Setelah unset(), indeks yang tersisa adalah 0 dan 2. array_values() menyusun ulang indeks menjadi 0 dan 1.
TXT,
                'keywords'      => ['2', 'array_values'],
                'points'        => 5,
            ],
            [
                'number'        => 22,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => <<<'TXT'
Perhatikan kode berikut!

$buah = ["Apel", "Jeruk", "Mangga"];
$posisi = array_search("Apel", $buah);

if (!$posisi) {
    echo "Tidak ditemukan";
} else {
    echo "Ditemukan di indeks $posisi";
}

Apa output yang muncul, mengapa demikian, dan bagaimana cara memperbaikinya?
TXT,
                'answer_key'    => <<<'TXT'
Program menampilkan "Tidak ditemukan" karena array_search("Apel", $buah) mengembalikan 0, dan 0 dianggap falsy oleh !$posisi. Perbaikan: gunakan perbandingan ketat $posisi === false.
TXT,
                'keywords'      => ['tidak ditemukan', 'falsy', '==='],
                'points'        => 5,
            ],
            [
                'number'        => 23,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => 'Mengapa sort() sebaiknya tidak dipakai langsung pada array associative? Fungsi apa yang tepat, dan mengapa?',
                'answer_key'    => 'sort() mengurutkan nilai tetapi membuang atau mengatur ulang key, sehingga array associative kehilangan kuncinya. Gunakan asort() agar key dipertahankan.',
                'keywords'      => ['sort', 'asort', 'key'],
                'points'        => 5,
            ],
            [
                'number'        => 24,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => 'Perhatikan data kata berikut: kasur, kodok, katak, ini. Kata mana saja yang merupakan palindrom? Jelaskan singkat!',
                'answer_key'    => 'Kata yang palindrom: kodok, katak, dan ini. Kasur dibalik menjadi rusak sehingga bukan palindrom.',
                'keywords'      => ['kodok', 'katak', 'ini', 'kasur'],
                'points'        => 5,
            ],
            [
                'number'        => 25,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => 'Berapa hasil dari faktorial(4) jika memakai fungsi rekursif faktorial($n) dengan kasus dasar $n == 0 bernilai 1? Tuliskan perhitungannya!',
                'answer_key'    => 'faktorial(4) = 4 × 3 × 2 × 1 = 24.',
                'keywords'      => ['24'],
                'points'        => 5,
            ],
            [
                'number'        => 26,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => 'Dengan fungsi rekursif fibonacci($n) yang memiliki kasus dasar $n <= 1, berapakah fibonacci(6)? Tuliskan deretnya!',
                'answer_key'    => 'fibonacci(6) = 8. Deret Fibonacci: 0, 1, 1, 2, 3, 5, 8.',
                'keywords'      => ['8'],
                'points'        => 5,
            ],
            [
                'number'        => 27,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => <<<'TXT'
Fungsi rekursif hitungDigit($n) memakai kasus dasar $n < 10 (return 1) dan langkah rekursif 1 + hitungDigit(intdiv($n, 10)).

Berapa hasil hitungDigit(4729)? Tuliskan alurnya!
TXT,
                'answer_key'    => 'hitungDigit(4729) = 4. Setiap panggilan membuang satu digit: 4729 → 472 → 47 → 4, lalu berhenti pada kasus dasar $n < 10.',
                'keywords'      => ['4', '472'],
                'points'        => 5,
            ],
            [
                'number'        => 28,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => 'Berapa hasil pangkat(3, 3) jika fungsi rekursifnya memakai kasus dasar $eksponen == 0 bernilai 1 dan langkah rekursif $basis * pangkat($basis, $eksponen - 1)?',
                'answer_key'    => 'pangkat(3, 3) = 3 × 3 × 3 = 27.',
                'keywords'      => ['27'],
                'points'        => 5,
            ],
            [
                'number'        => 29,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => 'Data [5, 1, 4, 2, 8] diurutkan menaik dengan bubble sort. Bagaimana isi array setelah putaran (pass) pertama selesai?',
                'answer_key'    => 'Setelah putaran pertama: [1, 4, 2, 5, 8]. Nilai 8 sudah berada di posisi paling kanan.',
                'keywords'      => ['1, 4, 2, 5, 8'],
                'points'        => 5,
            ],
            [
                'number'        => 30,
                'section'       => 'logika',
                'type'          => 'isian',
                'question_text' => 'Deret angka: 2, 3, 4, 7, 9, 11. Dengan fungsi cekPrima dari mesin integer, angka mana saja yang prima? Jelaskan angka yang bukan prima!',
                'answer_key'    => 'Bilangan prima: 2, 3, 7, 11. Angka 4 habis dibagi 2 dan 9 habis dibagi 3, sehingga bukan prima.',
                'keywords'      => ['2, 3, 7', '11', 'prima'],
                'points'        => 5,
            ],

            // ═══ BAGIAN C — CODING ═══
            [
                'number'        => 31,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => 'Buatlah function hitungRataRata(array $nilai) yang mengembalikan rata-rata nilai. Function harus aman ketika array kosong (tidak terjadi pembagian dengan nol).',
                'answer_key'    => <<<'TXT'
function hitungRataRata(array $nilai): float {
    $jumlah = count($nilai);

    if ($jumlah === 0) {
        return 0;
    }

    return array_sum($nilai) / $jumlah;
}
TXT,
                'keywords'      => ['hitungratarata', 'count($nilai)', 'array_sum', '=== 0'],
                'points'        => 5,
            ],
            [
                'number'        => 32,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => 'Buatlah function nilaiTerbesar(array $nilai) yang mencari nilai terbesar TANPA memakai max(). Gunakan perulangan dan inisialisasi dari elemen pertama.',
                'answer_key'    => <<<'TXT'
function nilaiTerbesar(array $nilai) {
    $terbesar = $nilai[0];

    foreach ($nilai as $n) {
        if ($n > $terbesar) {
            $terbesar = $n;
        }
    }

    return $terbesar;
}
TXT,
                'keywords'      => ['nilaiterbesar', 'terbesar = $nilai[0]', 'foreach', '> $terbesar'],
                'points'        => 5,
            ],
            [
                'number'        => 33,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => 'Buatlah function cekPrima(int $angka): bool sesuai mesin integer. Angka kurang dari 2 bukan prima. Gunakan perulangan pembagi dari 2 sampai sebelum angka.',
                'answer_key'    => <<<'TXT'
function cekPrima(int $angka): bool {
    if ($angka < 2) {
        return false;
    }

    for ($pembagi = 2; $pembagi < $angka; $pembagi++) {
        if ($angka % $pembagi === 0) {
            return false;
        }
    }

    return true;
}
TXT,
                'keywords'      => ['cekprima', 'angka < 2', '% $pembagi', 'return true'],
                'points'        => 5,
            ],
            [
                'number'        => 34,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => 'Tuliskan function bubbleSort(array $data): array yang mengurutkan array menaik. Gunakan flag $tukar agar loop berhenti lebih awal jika tidak ada pertukaran.',
                'answer_key'    => <<<'TXT'
function bubbleSort(array $data): array {
    $n = count($data);

    for ($i = 0; $i < $n - 1; $i++) {
        $tukar = false;

        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($data[$j] > $data[$j + 1]) {
                $temp = $data[$j];
                $data[$j] = $data[$j + 1];
                $data[$j + 1] = $temp;
                $tukar = true;
            }
        }

        if (!$tukar) {
            break;
        }
    }

    return $data;
}
TXT,
                'keywords'      => ['bubblesort', '$data[$j] > $data[$j + 1]', '$temp', 'tukar', 'break'],
                'points'        => 5,
            ],
            [
                'number'        => 35,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => 'Tuliskan function insertionSort(array $data): array yang mengurutkan array menaik dengan menyisipkan kunci ke posisi yang tepat.',
                'answer_key'    => <<<'TXT'
function insertionSort(array $data): array {
    $n = count($data);

    for ($i = 1; $i < $n; $i++) {
        $kunci = $data[$i];
        $j = $i - 1;

        while ($j >= 0 && $data[$j] > $kunci) {
            $data[$j + 1] = $data[$j];
            $j--;
        }

        $data[$j + 1] = $kunci;
    }

    return $data;
}
TXT,
                'keywords'      => ['insertionsort', '$kunci = $data[$i]', 'while', '$j--', '$data[$j + 1]'],
                'points'        => 5,
            ],
            [
                'number'        => 36,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => 'Tuliskan function countingSort(array $data): array untuk bilangan bulat non-negatif. Hitung frekuensi nilai, lalu susun ulang hasilnya.',
                'answer_key'    => <<<'TXT'
function countingSort(array $data): array {
    if (empty($data)) {
        return [];
    }

    $maks = max($data);
    $hitung = array_fill(0, $maks + 1, 0);

    foreach ($data as $nilai) {
        $hitung[$nilai]++;
    }

    $hasil = [];
    for ($i = 0; $i <= $maks; $i++) {
        for ($j = 0; $j < $hitung[$i]; $j++) {
            $hasil[] = $i;
        }
    }

    return $hasil;
}
TXT,
                'keywords'      => ['countingsort', 'max($data)', 'array_fill', '$hitung[$nilai]++'],
                'points'        => 5,
            ],
            [
                'number'        => 37,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => 'Tuliskan fungsi rekursif faktorial($n) dengan kasus dasar $n == 0 mengembalikan 1.',
                'answer_key'    => <<<'TXT'
function faktorial($n) {
    if ($n == 0) {
        return 1;
    }

    return $n * faktorial($n - 1);
}
TXT,
                'keywords'      => ['$n == 0', 'return 1', '$n * faktorial($n - 1)'],
                'points'        => 5,
            ],
            [
                'number'        => 38,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => 'Tuliskan fungsi rekursif fibonacci($n) dengan kasus dasar $n <= 1 mengembalikan $n.',
                'answer_key'    => <<<'TXT'
function fibonacci($n) {
    if ($n <= 1) {
        return $n;
    }

    return fibonacci($n - 1) + fibonacci($n - 2);
}
TXT,
                'keywords'      => ['$n <= 1', 'return $n', 'fibonacci($n - 1) + fibonacci($n - 2)'],
                'points'        => 5,
            ],
            [
                'number'        => 39,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => 'Buatlah abstract class MesinKata dengan properti $kata, constructor yang memecah teks menjadi array kata (explode), dan abstract method jalankan(). Lalu buat class CekPalindrom extends MesinKata yang mengembalikan array hasil cek palindrom memakai strrev().',
                'answer_key'    => <<<'TXT'
abstract class MesinKata {
    protected $kata;

    public function __construct($teks) {
        $this->kata = explode(' ', trim($teks));
    }

    abstract public function jalankan();
}

class CekPalindrom extends MesinKata {
    public function jalankan() {
        $hasil = [];

        foreach ($this->kata as $kata) {
            $kecil = strtolower($kata);
            $balik = strrev($kecil);
            $hasil[] = ['kata' => $kata, 'palindrom' => $kecil === $balik];
        }

        return $hasil;
    }
}
TXT,
                'keywords'      => ['abstract class', 'explode', 'extends', 'strrev'],
                'points'        => 5,
            ],
            [
                'number'        => 40,
                'section'       => 'coding',
                'type'          => 'coding',
                'question_text' => <<<'TXT'
Perhatikan struktur session keranjang belanja berikut!

$_SESSION["keranjang"] = [
    ["nama" => "Buku", "harga" => 5000, "jumlah" => 2],
    ["nama" => "Pulpen", "harga" => 3000, "jumlah" => 3],
];

Tuliskan kode perulangan untuk menghitung $totalItem (jumlah seluruh barang) dan $totalBayar (harga × jumlah).
TXT,
                'answer_key'    => <<<'TXT'
$totalItem = 0;
$totalBayar = 0;

foreach ($_SESSION['keranjang'] as $item) {
    $totalItem += $item['jumlah'];
    $totalBayar += $item['harga'] * $item['jumlah'];
}

echo "Total item: $totalItem";
echo "Total bayar: $totalBayar";
TXT,
                'keywords'      => ['foreach', 'totalitem +=', 'totalbayar +=', '$_session'],
                'points'        => 5,
            ],
        ];
    }
}
