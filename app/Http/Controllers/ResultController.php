<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF;

class ResultController extends Controller
{
    /**
     * DISC personality descriptions
     */
    private $discColors = [
        'D' => '#534AB7',
        'I' => '#D85A30',
        'S' => '#1D9E75',
        'C' => '#BA7517'
    ];

    private $discBg = [
        'D' => '#EEEDFE',
        'I' => '#FAECE7',
        'S' => '#E1F5EE',
        'C' => '#FAEEDA'
    ];

    private $discNames = [
        'D' => 'Dominance',
        'I' => 'Influence',
        'S' => 'Steadiness',
        'C' => 'Conscientiousness'
    ];

    private $discDesc = [
        'D' => [
            'sub' => 'Tipe Dominan & Pemimpin',
            'traits' => ['Berorientasi hasil', 'Pengambil keputusan cepat', 'Kompetitif', 'Tegas & langsung', 'Menyukai tantangan', 'Mandiri'],
            'desc' => 'Kamu adalah tipe yang berorientasi pada hasil dan bertindak cepat. Kamu percaya diri dalam mengambil keputusan dan tidak takut menghadapi tantangan. Kamu cenderung fokus pada tujuan dan suka memegang kendali.',
            'work' => 'Kamu bekerja paling baik ketika diberi otonomi dan tantangan yang jelas. Lingkungan kerja yang kompetitif dan kesempatan memimpin sangat cocok untukmu. Kamu lebih suka hasil akhir daripada proses yang panjang.'
        ],
        'I' => [
            'sub' => 'Tipe Sosial & Antusias',
            'traits' => ['Ekspresif & antusias', 'Mudah bergaul', 'Persuasif', 'Kreatif', 'Optimistis', 'Senang jadi pusat perhatian'],
            'desc' => 'Kamu adalah pribadi yang hangat, ekspresif, dan mudah bergaul. Kamu memiliki kemampuan alami untuk mempengaruhi dan menginspirasi orang lain. Energimu yang positif membuat orang nyaman berada di sekitarmu.',
            'work' => 'Kamu bersinar dalam pekerjaan yang melibatkan interaksi sosial, presentasi, atau kolaborasi. Lingkungan kerja yang dinamis dan penuh variasi sangat cocok denganmu. Rutinitas yang monoton cenderung membuatmu cepat bosan.'
        ],
        'S' => [
            'sub' => 'Tipe Stabil & Kooperatif',
            'traits' => ['Sabar & konsisten', 'Pendengar yang baik', 'Loyal & dapat diandalkan', 'Kooperatif', 'Menghindari konflik', 'Bekerja dengan ritme stabil'],
            'desc' => 'Kamu adalah pribadi yang sabar, stabil, dan sangat dapat diandalkan. Kamu dikenal sebagai pendengar yang baik dan selalu siap membantu orang lain. Loyalitasmu terhadap tim dan pekerjaan sangat tinggi.',
            'work' => 'Kamu bekerja paling baik dalam lingkungan yang harmonis dan terstruktur. Kamu lebih menyukai rutinitas yang jelas dan hubungan kerja jangka panjang. Perubahan mendadak atau konflik bisa membuatmu kurang nyaman.'
        ],
        'C' => [
            'sub' => 'Tipe Analitis & Teliti',
            'traits' => ['Teliti & sistematis', 'Berorientasi pada kualitas', 'Analitis', 'Terorganisir', 'Berpikir sebelum bertindak', 'Menyukai data & fakta'],
            'desc' => 'Kamu adalah pribadi yang analitis, teliti, dan berorientasi pada kualitas tinggi. Kamu suka memahami sesuatu secara mendalam sebelum mengambil keputusan. Standar kerjamu sangat tinggi dan kamu selalu berusaha akurat.',
            'work' => 'Kamu bekerja paling baik ketika ada panduan yang jelas dan waktu yang cukup untuk menganalisis. Pekerjaan yang membutuhkan presisi, riset, dan perhatian terhadap detail sangat sesuai denganmu.'
        ]
    ];

    /**
     * Calculate and display the result
     */
    public function show()
    {
        $answers = session('disc_answers', []);

        if (count($answers) < 90) {
            return redirect()->route('disc.quiz', ['no' => count($answers) + 1]);
        }

        $questions = $this->getQuestions();
        $scores = $this->calculateScores($answers, $questions);
        $total = array_sum($scores);

        // Calculate percentages
        $percentages = [];
        foreach ($scores as $type => $score) {
            $percentages[$type] = $total > 0 ? round(($score / $total) * 100) : 0;
        }

        // Find primary type
        $primary = array_keys($scores, max($scores))[0];

        $result = [
            'primary' => $primary,
            'primaryName' => $this->discNames[$primary],
            'primarySub' => $this->discDesc[$primary]['sub'],
            'scores' => $scores,
            'percentages' => $percentages,
            'traits' => $this->discDesc[$primary]['traits'],
            'desc' => $this->discDesc[$primary]['desc'],
            'work' => $this->discDesc[$primary]['work'],
            'colors' => $this->discColors,
            'bg' => $this->discBg
        ];

        return view('disc.result', compact('result'));
    }

    /**
     * Generate and download PDF result
     */
    public function pdf()
    {
        $answers = session('disc_answers', []);

        if (count($answers) < 90) {
            return redirect()->route('disc.quiz', ['no' => count($answers) + 1]);
        }

        $questions = $this->getQuestions();
        $scores = $this->calculateScores($answers, $questions);
        $total = array_sum($scores);

        // Calculate percentages
        $percentages = [];
        foreach ($scores as $type => $score) {
            $percentages[$type] = $total > 0 ? round(($score / $total) * 100) : 0;
        }

        // Find primary type
        $primary = array_keys($scores, max($scores))[0];

        $result = [
            'primary' => $primary,
            'primaryName' => $this->discNames[$primary],
            'primarySub' => $this->discDesc[$primary]['sub'],
            'scores' => $scores,
            'percentages' => $percentages,
            'traits' => $this->discDesc[$primary]['traits'],
            'desc' => $this->discDesc[$primary]['desc'],
            'work' => $this->discDesc[$primary]['work'],
            'colors' => $this->discColors,
            'bg' => $this->discBg
        ];

        $pdf = PDF::loadView('disc.pdf', compact('result'));
        return $pdf->download("hasil-disc-{$primary}.pdf");
    }

    /**
     * Calculate DISC scores from answers
     */
    private function calculateScores($answers, $questions)
    {
        $scores = ['D' => 0, 'I' => 0, 'S' => 0, 'C' => 0];

        foreach ($answers as $index => $answer) {
            if (isset($questions[$index])) {
                if ($answer == 1) {
                    $scores[$questions[$index]['sa']]++;
                } else {
                    $scores[$questions[$index]['sb']]++;
                }
            }
        }

        return $scores;
    }

    /**
     * Get all DISC questions (same as DiscTestController)
     */
    private function getQuestions()
    {
        return [
            ['a' => 'Saya seorang pekerja keras', 'b' => 'Saya bukan seorang pemurung', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya suka bekerja lebih baik dari orang lain', 'b' => 'Saya suka mengerjakan apa yang sedang saya kerjakan, sampai dengan selesai', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya suka menunjukkan caranya melaksanakan sesuatu hal', 'b' => 'Saya ingin bekerja sebaik mungkin', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya suka berkelakar', 'b' => 'Saya senang mengatakan kepada orang lain, apa yang harus dilakukannya', 'sa' => 'I', 'sb' => 'D'],
            ['a' => 'Saya suka menggabungkan diri dengan kelompok-kelompok', 'b' => 'Saya suka diperhatikan oleh kelompok-kelompok', 'sa' => 'S', 'sb' => 'I'],
            ['a' => 'Saya senang bersahabat intim dengan orang', 'b' => 'Saya senang bersahabat dengan sekelompok orang', 'sa' => 'S', 'sb' => 'I'],
            ['a' => 'Saya cepat berubah bila hal itu diperlukan', 'b' => 'Saya berusaha untuk intim dengan teman-teman', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya suka membalas dendam bila saya benar-benar tersakiti', 'b' => 'Saya suka melakukan hal-hal yang baru dan berbeda', 'sa' => 'D', 'sb' => 'I'],
            ['a' => 'Saya ingin atasan saya menyukai saya', 'b' => 'Saya suka mengatakan kepada orang lain, bila mereka salah', 'sa' => 'S', 'sb' => 'D'],
            ['a' => 'Saya suka mengikuti perintah-perintah yang diberikan kepada saya', 'b' => 'Saya suka menyenangkan hati orang yang memimpin saya', 'sa' => 'C', 'sb' => 'S'],
            ['a' => 'Saya mencoba sesuatu sekuat tenaga', 'b' => 'Saya seorang yang tertib. Saya meletakkan sesuatu pada tempatnya', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya membuat orang lain melakukan yang saya inginkan', 'b' => 'Saya bukan orang yang cepat gusar', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya suka mengatakan kepada kelompok, apa yang harus dilakukan', 'b' => 'Saya menekuni satu pekerjaan sampai dengan selesai', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya ingin tampak bersemangat dan menarik', 'b' => 'Saya ingin menjadi sangat sukses', 'sa' => 'I', 'sb' => 'D'],
            ['a' => 'Saya suka menyelaraskan diri dengan kelompok', 'b' => 'Saya suka membantu orang lain menentukan pendapatnya', 'sa' => 'S', 'sb' => 'I'],
            ['a' => 'Saya cemas kalau orang lain tidak menyukai saya', 'b' => 'Saya senang kalau orang-orang memperhatikan saya', 'sa' => 'S', 'sb' => 'I'],
            ['a' => 'Saya suka mencoba sesuatu yang baru', 'b' => 'Saya lebih suka bekerja bersama orang-orang daripada bekerja sendiri', 'sa' => 'I', 'sb' => 'S'],
            ['a' => 'Kadang-kadang saya menyalahkan orang lain bila terjadi kesalahan', 'b' => 'Saya cemas bila seseorang tidak menyukai saya', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya suka menyenangkan hati orang yang memimpin saya', 'b' => 'Saya suka mencoba pekerjaan-pekerjaan yang baru dan berbeda', 'sa' => 'S', 'sb' => 'I'],
            ['a' => 'Saya menyukai petunjuk yang terperinci untuk melakukan suatu pekerjaan', 'b' => 'Saya suka mengatakan kepada orang lain bila mereka mengganggu saya', 'sa' => 'C', 'sb' => 'D'],
            ['a' => 'Saya selalu mencoba sekuat tenaga', 'b' => 'Saya senang bekerja dengan sangat cermat dan hati-hati', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya adalah seorang pemimpin yang baik', 'b' => 'Saya mengorganisir tugas-tugas secara baik', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya mudah menjadi gusar', 'b' => 'Saya seorang yang lambat dalam mengambil keputusan', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya senang mengerjakan beberapa pekerjaan pada waktu yang bersamaan', 'b' => 'Bila dalam kelompok saya lebih banyak diam', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya senang bila diundang', 'b' => 'Saya ingin melakukan sesuatu lebih baik dari orang lain', 'sa' => 'I', 'sb' => 'D'],
            ['a' => 'Saya suka berteman intim dengan teman-teman saya', 'b' => 'Saya suka memberikan nasihat kepada orang lain', 'sa' => 'S', 'sb' => 'D'],
            ['a' => 'Saya suka melakukan hal-hal yang baru dan berbeda', 'b' => 'Saya suka menceritakan keberhasilan saya dalam mengerjakan tugas', 'sa' => 'I', 'sb' => 'D'],
            ['a' => 'Bila saya benar saya suka mempertahankannya mati-matian', 'b' => 'Saya suka bergabung ke dalam suatu kelompok', 'sa' => 'D', 'sb' => 'I'],
            ['a' => 'Saya tidak mau berbeda dengan orang lain', 'b' => 'Saya berusaha untuk sangat intim dengan orang lain', 'sa' => 'S', 'sb' => 'S'],
            ['a' => 'Saya suka diajari mengenai caranya mengerjakan suatu pekerjaan', 'b' => 'Saya mudah merasa jemu (bosan)', 'sa' => 'C', 'sb' => 'I'],
            ['a' => 'Saya bekerja keras', 'b' => 'Saya banyak berpikir dan berencana', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya memimpin kelompok', 'b' => 'Hal-hal yang kecil (detail) menarik hati saya', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya cepat dan mudah mengambil keputusan', 'b' => 'Saya meletakkan segala sesuatu secara rapih dan teratur', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Tugas-tugas saya kerjakan secara cepat', 'b' => 'Saya jarang marah atau sedih', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya ingin menjadi bagian dari kelompok', 'b' => 'Pada suatu waktu tertentu saya hanya ingin mengerjakan satu tugas saja', 'sa' => 'I', 'sb' => 'C'],
            ['a' => 'Saya berusaha untuk intim dengan teman-teman saya', 'b' => 'Saya berusaha keras untuk menjadi yang terbaik', 'sa' => 'S', 'sb' => 'D'],
            ['a' => 'Saya menyukai mode baju baru dan tipe-tipe mobil baru', 'b' => 'Saya ingin menjadi penanggung jawab bagi orang-orang lain', 'sa' => 'I', 'sb' => 'D'],
            ['a' => 'Saya suka berdebat', 'b' => 'Saya ingin diperhatikan', 'sa' => 'D', 'sb' => 'I'],
            ['a' => 'Saya suka menyenangkan hati yang memimpin saya', 'b' => 'Saya tertarik menjadi anggota dari suatu kelompok', 'sa' => 'S', 'sb' => 'I'],
            ['a' => 'Saya senang mengikuti aturan secara tertib', 'b' => 'Saya suka orang lain benar-benar mengenali saya', 'sa' => 'C', 'sb' => 'I'],
            ['a' => 'Saya mencoba sekuat tenaga', 'b' => 'Saya sangat menyenangkan', 'sa' => 'D', 'sb' => 'I'],
            ['a' => 'Orang lain beranggapan bahwa saya adalah seorang pemimpin yang baik', 'b' => 'Saya berpikir jauh ke depan dan terperinci', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Seringkali saya memanfaatkan peluang', 'b' => 'Saya senang memperhatikan hal-hal sampai sekecil-kecilnya', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Orang lain menganggap saya bekerja cepat', 'b' => 'Orang lain menganggap saya dapat melakukan penataan yang rapi dan teratur', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya menyukai permainan-permainan dan olahraga', 'b' => 'Saya sangat menyenangkan', 'sa' => 'I', 'sb' => 'I'],
            ['a' => 'Saya senang bila orang-orang dapat intim dan bersahabat', 'b' => 'Saya selalu berusaha menyelesaikan apa yang telah saya mulai', 'sa' => 'S', 'sb' => 'S'],
            ['a' => 'Saya suka bereksperimen dan mencoba sesuatu yang baru', 'b' => 'Saya suka mengerjakan pekerjaan-pekerjaan yang sulit dengan baik', 'sa' => 'I', 'sb' => 'D'],
            ['a' => 'Saya senang diperlakukan dengan adil', 'b' => 'Saya senang mengajari orang lain bagaimana caranya mengerjakan sesuatu', 'sa' => 'C', 'sb' => 'D'],
            ['a' => 'Saya suka mengerjakan apa yang diharapkan dari saya', 'b' => 'Saya suka menarik perhatian', 'sa' => 'S', 'sb' => 'I'],
            ['a' => 'Saya suka petunjuk-petunjuk terinci dalam melaksanakan pekerjaan', 'b' => 'Saya senang berada bersama dengan orang lain', 'sa' => 'C', 'sb' => 'I'],
            ['a' => 'Saya selalu berusaha mengerjakan tugas secara sempurna', 'b' => 'Orang lain menganggap saya tidak mengenal lelah dalam bekerja sehari-hari', 'sa' => 'C', 'sb' => 'D'],
            ['a' => 'Saya tergolong tipe pemimpin', 'b' => 'Saya mudah berteman', 'sa' => 'D', 'sb' => 'I'],
            ['a' => 'Saya memanfaatkan peluang-peluang', 'b' => 'Saya banyak berpikir', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya bekerja dengan kecepatan yang mantap dan cepat', 'b' => 'Saya senang melakukan hal-hal yang detail', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya memiliki banyak energi untuk bermain-main dan olahraga', 'b' => 'Saya menempatkan segala sesuatunya secara rapi dan teratur', 'sa' => 'I', 'sb' => 'C'],
            ['a' => 'Saya bergaul dengan semua orang', 'b' => 'Saya pandai mengendalikan diri', 'sa' => 'I', 'sb' => 'S'],
            ['a' => 'Saya ingin berkenalan dengan orang-orang baru dan mengerjakan hal baru', 'b' => 'Saya selalu ingin menyelesaikan pekerjaan yang sudah saya mulai', 'sa' => 'I', 'sb' => 'S'],
            ['a' => 'Biasanya saya bersikeras mengenai apa yang saya yakini', 'b' => 'Biasanya saya suka bekerja keras', 'sa' => 'D', 'sb' => 'D'],
            ['a' => 'Saya menyukai saran-saran dari orang-orang yang saya kagumi', 'b' => 'Saya senang mengatur orang lain', 'sa' => 'S', 'sb' => 'D'],
            ['a' => 'Saya biarkan orang-orang lain mempengaruhi saya', 'b' => 'Saya suka menerima banyak perhatian', 'sa' => 'S', 'sb' => 'I'],
            ['a' => 'Biasanya saya bekerja sangat keras', 'b' => 'Biasanya saya bekerja cepat', 'sa' => 'D', 'sb' => 'D'],
            ['a' => 'Bila saya berbicara kelompok akan mendengarkan', 'b' => 'Saya terampil dalam menggunakan alat-alat kerja', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya lambat membina persahabatan', 'b' => 'Saya lambat dalam mengambil keputusan', 'sa' => 'C', 'sb' => 'C'],
            ['a' => 'Biasanya saya makan secara cepat', 'b' => 'Saya suka membaca', 'sa' => 'D', 'sb' => 'C'],
            ['a' => 'Saya menyukai pekerjaan yang memungkinkan saya berkeliling', 'b' => 'Saya menyukai pekerjaan yang harus dilakukan secara teliti', 'sa' => 'I', 'sb' => 'C'],
            ['a' => 'Saya berteman sebanyak mungkin', 'b' => 'Saya dapat menemukan hal-hal yang saya pindahkan', 'sa' => 'I', 'sb' => 'C'],
            ['a' => 'Perencanaan saya jauh ke masa depan', 'b' => 'Saya selalu menyenangkan', 'sa' => 'C', 'sb' => 'I'],
            ['a' => 'Saya merasa bangga akan nama baik saya', 'b' => 'Saya tetap menekuni satu permasalahan sampai ia terselesaikan', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya suka menyenangkan hati orang-orang yang saya kagumi', 'b' => 'Saya suka menjadi orang yang berhasil', 'sa' => 'S', 'sb' => 'D'],
            ['a' => 'Saya senang bila orang-orang lain mengambil keputusan untuk kelompok', 'b' => 'Saya suka mengambil keputusan kelompok', 'sa' => 'S', 'sb' => 'D'],
            ['a' => 'Saya selalu berusaha sangat keras', 'b' => 'Saya cepat dan mudah mengambil keputusan', 'sa' => 'D', 'sb' => 'D'],
            ['a' => 'Biasanya kelompok saya mengerjakan hal-hal yang saya inginkan', 'b' => 'Biasanya saya tergesa-gesa', 'sa' => 'D', 'sb' => 'D'],
            ['a' => 'Saya seringkali merasa lelah', 'b' => 'Saya lambat di dalam mengambil keputusan', 'sa' => 'S', 'sb' => 'C'],
            ['a' => 'Saya bekerja dengan cepat', 'b' => 'Saya mudah mendapatkan kawan', 'sa' => 'D', 'sb' => 'I'],
            ['a' => 'Biasanya saya bersemangat atau bergairah', 'b' => 'Sebagian besar waktu saya untuk berpikir', 'sa' => 'I', 'sb' => 'C'],
            ['a' => 'Saya sangat hangat kepada orang-orang', 'b' => 'Saya menyukai pekerjaan yang menuntut ketepatan', 'sa' => 'I', 'sb' => 'C'],
            ['a' => 'Saya banyak berpikir dan berencana', 'b' => 'Saya meletakkan segala sesuatu pada tempatnya', 'sa' => 'C', 'sb' => 'C'],
            ['a' => 'Saya suka tugas yang perlu ditekuni sampai kepada hal sedetailnya', 'b' => 'Saya tidak cepat marah', 'sa' => 'C', 'sb' => 'S'],
            ['a' => 'Saya senang mengikuti orang-orang yang saya kagumi', 'b' => 'Saya selalu menyelesaikan pekerjaan yang saya mulai', 'sa' => 'S', 'sb' => 'S'],
            ['a' => 'Saya menyukai petunjuk-petunjuk yang jelas', 'b' => 'Saya suka bekerja keras', 'sa' => 'C', 'sb' => 'D'],
            ['a' => 'Saya mengejar apa yang saya inginkan', 'b' => 'Saya adalah seorang pemimpin yang baik', 'sa' => 'D', 'sb' => 'D'],
            ['a' => 'Saya membuat orang lain bekerja keras', 'b' => 'Saya adalah orang yang gampangan tidak banyak mempertimbangkan', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya membuat keputusan-keputusan secara cepat', 'b' => 'Bicara saya sangat cepat', 'sa' => 'D', 'sb' => 'I'],
            ['a' => 'Biasanya saya bekerja tergesa-gesa', 'b' => 'Saya secara teratur berolahraga', 'sa' => 'D', 'sb' => 'S'],
            ['a' => 'Saya tidak suka bertemu dengan orang-orang', 'b' => 'Saya cepat lelah', 'sa' => 'C', 'sb' => 'S'],
            ['a' => 'Saya mempunyai banyak sekali teman', 'b' => 'Saya memiliki banyak waktu untuk berpikir', 'sa' => 'I', 'sb' => 'C'],
            ['a' => 'Saya suka bekerja dengan teori', 'b' => 'Saya suka bekerja sedetail-detailnya', 'sa' => 'C', 'sb' => 'C'],
            ['a' => 'Saya suka bekerja dengan sedetail-detailnya', 'b' => 'Saya suka mengorganisir pekerjaan saya', 'sa' => 'C', 'sb' => 'C'],
            ['a' => 'Saya meletakkan segala sesuatu pada tempatnya', 'b' => 'Saya selalu menyenangkan', 'sa' => 'C', 'sb' => 'I'],
            ['a' => 'Saya senang diberi petunjuk mengenai apa yang harus saya lakukan', 'b' => 'Saya harus menyelesaikan apa yang sudah saya mulai', 'sa' => 'C', 'sb' => 'S'],
        ];
    }
}
