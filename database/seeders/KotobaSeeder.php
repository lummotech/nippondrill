<?php

namespace Database\Seeders;

use App\Models\Kotoba;
use App\Support\KanaRomaji;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class KotobaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 180 high-frequency SSW (Tokutei Ginou) & workplace Japanese vocabulary across all 9 categories (20 each)
        $seedData = [
            // === 1. HARIAN (20) ===
            ['挨拶', 'あいさつ', 'aisatsu', 'Salam / Sapaan', 'harian', '毎朝、元気よく挨拶します。', 'Setiap pagi menyapa dengan bersemangat.'],
            ['確認', 'かくにん', 'kakunin', 'Konfirmasi / Cek', 'harian', '作業の前に必ず確認してください。', 'Pastikan mengecek sebelum mulai bekerja.'],
            ['連絡', 'れんらく', 'renraku', 'Menghubungi / Kabar', 'harian', '遅れるときはすぐ連絡します。', 'Saat akan terlambat, segera menghubungi.'],
            ['報告', 'ほうこく', 'houkoku', 'Laporan', 'harian', '仕事が終わったら上司に報告します。', 'Setelah pekerjaan selesai, melapor ke atasan.'],
            ['相談', 'そうだん', 'soudan', 'Konsultasi / Diskusi', 'harian', '困ったことがあれば先輩に相談します。', 'Jika ada kesulitan, berkonsultasi dengan senior.'],
            ['準備', 'じゅんび', 'junbi', 'Persiapan', 'harian', '開店の前に準備を終わらせます。', 'Menyelesaikan persiapan sebelum toko buka.'],
            ['片付け', 'かたづけ', 'katazuke', 'Membereskan / Merapikan', 'harian', '使った道具は元の場所へ片付けます。', 'Merapikan alat yang dipakai ke tempat semula.'],
            ['休憩', 'きゅうけい', 'kyuukei', 'Istirahat', 'harian', '十二時から一時間休憩します。', 'Istirahat satu jam mulai pukul dua belas.'],
            ['遅刻', 'ちこく', 'chikoku', 'Terlambat', 'harian', '電車が遅れて遅刻しそうです。', 'Kereta terlambat sehingga sepertinya akan telat.'],
            ['欠勤', 'けっきん', 'kekkin', 'Absen / Tidak Masuk Kerja', 'harian', '熱があるので今日は欠勤します。', 'Karena demam, hari ini izin tidak masuk kerja.'],
            ['残業', 'ざんぎょう', 'zangyou', 'Lembur', 'harian', '忙しい日は一時間ほど残業します。', 'Pada hari sibuk, lembur sekitar satu jam.'],
            ['予定', 'よてい', 'yotei', 'Jadwal / Rencana', 'harian', '今週の予定を確認しておきます。', 'Mengecek jadwal minggu ini terlebih dahulu.'],
            ['注意', 'ちゅうい', 'chuui', 'Perhatian / Hati-hati', 'harian', '足元が滑りやすいので注意してください。', 'Lantai licin, harap berhati-hati.'],
            ['約束', 'やくそく', 'yakusoku', 'Janji', 'harian', '時間の約束をしっかり守ります。', 'Menepati janji waktu dengan baik.'],
            ['説明', 'せつめい', 'setsumei', 'Penjelasan', 'harian', '新しいルールを丁寧に説明します。', 'Menjelaskan aturan baru dengan sopan.'],
            ['理解', 'りかい', 'rikai', 'Pemahaman / Mengerti', 'harian', '手順をしっかり理解してから始めます。', 'Memahami prosedur dengan baik sebelum mulai.'],
            ['協力', 'きょうりょく', 'kyouryoku', 'Kerja Sama', 'harian', 'チームみんなで協力して進めます。', 'Mengerjakan bersama dengan kerja sama tim.'],
            ['記録', 'きろく', 'kiroku', 'Catatan / Rekam Data', 'harian', '毎日の作業内容をノートに記録します。', 'Mencatat isi pekerjaan harian di buku catatan.'],
            ['変更', 'へんこう', 'henkou', 'Perubahan', 'harian', 'シフトの変更を店長に伝えます。', 'Menyampaikan perubahan shift kepada manajer.'],
            ['終了', 'しゅうりょう', 'shuuryou', 'Selesai / Berakhir', 'harian', '本日の業務はこれで終了です。', 'Pekerjaan hari ini selesai sampai di sini.'],

            // === 2. KAIGO / PERAWATAN LANSIA (20) ===
            ['血圧', 'けつあつ', 'ketsuatsu', 'Tekanan Darah', 'kaigo', '毎朝、利用者さんの血圧を測ります。', 'Setiap pagi mengukur tekanan darah pengguna layanan.'],
            ['食事介助', 'しょくじかいじょ', 'shokuji kaijo', 'Bantuan Makan', 'kaigo', 'ゆっくり食事介助を行います。', 'Melakukan bantuan makan secara perlahan.'],
            ['車椅子', 'くるまいす', 'kurumaisu', 'Kursi Roda', 'kaigo', '車椅子のブレーキを確認します。', 'Memeriksa rem kursi roda.'],
            ['入浴介助', 'にゅうよくかいじょ', 'nyuuyoku kaijo', 'Bantuan Mandi', 'kaigo', 'お湯の温度を確かめて入浴介助します。', 'Memastikan suhu air sebelum membantu mandi.'],
            ['排泄介助', 'はいせつかいじょ', 'haisetsu kaijo', 'Bantuan Buang Air', 'kaigo', 'プライバシーを守って排泄介助をします。', 'Menjaga privasi saat membantu buang air.'],
            ['移乗', 'いじょう', 'ijou', 'Pemindahan (Kasur ↔ Kursi)', 'kaigo', 'ベッドから車椅子へ安全に移乗します。', 'Memindahkan dari ranjang ke kursi roda dengan aman.'],
            ['体温', 'たいおん', 'taion', 'Suhu Tubuh', 'kaigo', '体温計で体温を測りましょう。', 'Mari mengukur suhu tubuh dengan termometer.'],
            ['脈拍', 'みゃくはく', 'myakuhaku', 'Denyut Nadi', 'kaigo', '手首で脈拍の速さを確認します。', 'Mengecek kecepatan denyut nadi di pergelangan tangan.'],
            ['服薬', 'ふくやく', 'fukuyaku', 'Minum Obat', 'kaigo', '食後の服薬を忘れないように確認します。', 'Memastikan minum obat setelah makan tidak terlupa.'],
            ['転倒', 'てんとう', 'tentou', 'Terjatuh', 'kaigo', '転倒を防ぐために廊下を明るくします。', 'Menerangi lorong untuk mencegah jatuh.'],
            ['誤嚥', 'ごえん', 'goen', 'Tersedak / Aspirasi', 'kaigo', '誤嚥を防ぐため姿勢を整えます。', 'Mengatur posisi duduk untuk mencegah tersedak.'],
            ['認知症', 'にんちしょう', 'ninchishou', 'Demensia', 'kaigo', '認知症の方には優しく声をかけます。', 'Menyapa penderita demensia dengan lembut.'],
            ['着替え', 'きがえ', 'kigae', 'Ganti Pakaian', 'kaigo', 'お風呂のあとで着替えを手伝います。', 'Membantu ganti pakaian setelah mandi.'],
            ['口腔ケア', 'こうくうけあ', 'koukuu kea', 'Perawatan Mulut', 'kaigo', '食後に必ず口腔ケアを行います。', 'Selalu melakukan perawatan mulut setelah makan.'],
            ['夜勤', 'やきん', 'yakin', 'Shift Malam', 'kaigo', '夜勤のときは定期的に見回ります。', 'Saat shift malam melakukan patroli secara berkala.'],
            ['見守り', 'みまもり', 'mimamori', 'Pengawasan / Pendampingan', 'kaigo', 'ホールで利用者さんの見守りをします。', 'Melakukan pengawasan lansia di aula.'],
            ['利用者', 'りようしゃ', 'riyousha', 'Pengguna Layanan (Lansia)', 'kaigo', '利用者さんの体調を一番に考えます。', 'Mengutamakan kondisi kesehatan pengguna layanan.'],
            ['褥瘡', 'じょくそう', 'jokusou', 'Luka Tekan / Dekubitus', 'kaigo', '褥瘡予防のため体位交換をします。', 'Mengubah posisi tidur untuk mencegah luka tekan.'],
            ['散歩', 'さんぽ', 'sanpo', 'Jalan-Jalan Santai', 'kaigo', '天気がいいので庭を散歩しましょう。', 'Cuaca cerah, mari jalan santai di taman.'],
            ['ナースコール', 'なーすこーる', 'naasukooru', 'Bel Panggil Perawat', 'kaigo', 'ナースコールが鳴ったらすぐ駆けつけます。', 'Jika bel panggil berbunyi, segera menghampiri.'],

            // === 3. RESTORAN / PENGOLAHAN MAKANAN (20) ===
            ['衛生', 'えいせい', 'eisei', 'Kebersihan / Higienis', 'restoran', '食品の衛生管理はとても大切です。', 'Manajemen kebersihan makanan sangat penting.'],
            ['注文', 'ちゅうもん', 'chuumon', 'Pesanan', 'restoran', 'お客様から注文を受けます。', 'Menerima pesanan dari pelanggan.'],
            ['盛り付け', 'もりつけ', 'moritsuke', 'Penyajian / Plating', 'restoran', 'お皿にきれいに盛り付けます。', 'Menyajikan makanan dengan rapi di atas piring.'],
            ['食材', 'しょくざい', 'shokuzai', 'Bahan Makanan', 'restoran', '新鮮な食材を冷蔵庫で保管します。', 'Menyimpan bahan makanan segar di kulkas.'],
            ['賞味期限', 'しょうみきげん', 'shoumi kigen', 'Tanggal Baik Sebelum', 'restoran', '使う前に賞味期限を確認します。', 'Memeriksa tanggal kedaluwarsa sebelum memakai.'],
            ['食中毒', 'しょくちゅうどく', 'shokuchuudoku', 'Keracunan Makanan', 'restoran', '手洗いを徹底して食中毒を防ぎます。', 'Cuci tangan menyeluruh untuk mencegah keracunan makanan.'],
            ['加熱', 'かねつ', 'kanetsu', 'Pemanasan / Memasak Panas', 'restoran', 'お肉は中心まで十分に加熱します。', 'Memanaskan daging hingga matang ke bagian tengah.'],
            ['冷蔵', 'れいぞう', 'reizou', 'Pendinginan (Chiller)', 'restoran', '生魚はすぐに冷蔵保存します。', 'Ikan mentah segera disimpan di pendingin.'],
            ['冷凍', 'れいとう', 'reitou', 'Pembekuan (Freezer)', 'restoran', '冷凍庫の温度を毎日チェックします。', 'Mengecek suhu freezer setiap hari.'],
            ['仕込み', 'しこみ', 'shikomi', 'Persiapan Bahan Masak', 'restoran', '開店前に野菜の仕込みを済ませます。', 'Menyelesaikan persiapan sayur sebelum restoran buka.'],
            ['接客', 'せっきゃく', 'sekkyaku', 'Pelayanan Pelanggan', 'restoran', '笑顔で丁寧に接客します。', 'Melayani pelanggan dengan senyum dan sopan.'],
            ['会計', 'かいけい', 'kaikei', 'Pembayaran / Kasir', 'restoran', 'レジでお客様の会計を行います。', 'Memproses pembayaran pelanggan di kasir.'],
            ['アレルギー', 'あれるぎー', 'arerugii', 'Alergi Makanan', 'restoran', '食物アレルギーの有無を確認します。', 'Menanyakan ada tidaknya alergi makanan.'],
            ['まな板', 'まないた', 'manaita', 'Talenan', 'restoran', '肉用と野菜用のまな板を分けます。', 'Memisahkan talenan untuk daging dan sayuran.'],
            ['包丁', 'ほうちょう', 'houchou', 'Pisau Dapur', 'restoran', '使用後は包丁を洗って消毒します。', 'Setelah dipakai, mencuci dan mensterilkan pisau.'],
            ['配膳', 'はいぜん', 'haizen', 'Mengantar Hidangan', 'restoran', '温かい料理をすぐお客様へ配膳します。', 'Segera mengantar masakan hangat ke pelanggan.'],
            ['下膳', 'げぜん', 'gezen', 'Mengangkat Piring Kotor', 'restoran', '空いたお皿を丁寧に下膳します。', 'Mengangkat piring kosong dengan sopan.'],
            ['満席', 'まんせき', 'manseki', 'Penuh (Kursi Terisi Semua)', 'restoran', 'ただいま満席のため少々お待ちください。', 'Saat ini kursi penuh, mohon tunggu sebentar.'],
            ['持ち帰り', 'もちかえり', 'mochikaeri', 'Bawa Pulang (Takeaway)', 'restoran', 'お持ち帰り用の袋を用意します。', 'Menyiapkan kantong untuk pesanan bawa pulang.'],
            ['消毒', 'しょうどく', 'shoudoku', 'Disinfeksi / Sterilisasi', 'restoran', 'アルコールで手をしっかり消毒します。', 'Mensterilkan tangan dengan alkohol secara menyeluruh.'],

            // === 4. KONSTRUKSI (20) ===
            ['安全帯', 'あんぜんたい', 'anzentai', 'Sabuk Pengaman', 'konstruksi', '高い場所では安全帯をつけます。', 'Di tempat tinggi wajib memakai sabuk pengaman.'],
            ['ヘルメット', 'へるめっと', 'herumetto', 'Helm Proyek', 'konstruksi', '現場に入る前にヘルメットをかぶります。', 'Memakai helm proyek sebelum masuk lokasi kerja.'],
            ['足場', 'あしば', 'ashiba', 'Perancah / Scaffolding', 'konstruksi', '足場の上では走らないでください。', 'Jangan berlari di atas perancah.'],
            ['現場', 'げんば', 'genba', 'Lokasi Proyek / Lapangan', 'konstruksi', '朝八時に工事現場へ集合します。', 'Berkumpul di lokasi proyek pukul delapan pagi.'],
            ['朝礼', 'ちょうれい', 'chourei', 'Apel Pagi', 'konstruksi', '朝礼で今日の危険箇所を共有します。', 'Berbagi titik bahaya hari ini saat apel pagi.'],
            ['危険', 'きけん', 'kiken', 'Bahaya', 'konstruksi', '危険な場所には近づかないでください。', 'Jangan mendekati area berbahaya.'],
            ['安全靴', 'あんぜんぐつ', 'anzengutsu', 'Sepatu Safety', 'konstruksi', '作業中は必ず安全靴を履きます。', 'Selama bekerja wajib memakai sepatu safety.'],
            ['保護メガネ', 'ほごめがね', 'hogo megane', 'Kacamata Pelindung', 'konstruksi', '切断作業では保護メガネを使います。', 'Memakai kacamata pelindung saat memotong.'],
            ['図面', 'ずめん', 'zumen', 'Gambar Teknik / Blueprint', 'konstruksi', '図面を見て寸法を正確に測ります。', 'Melihat gambar teknik untuk mengukur dimensi dengan tepat.'],
            ['寸法', 'すんぽう', 'sunpou', 'Ukuran / Dimensi', 'konstruksi', '鉄筋の寸法をもう一度確認します。', 'Memeriksa ulang ukuran besi beton.'],
            ['資材', 'しざい', 'shizai', 'Material / Bahan Bangunan', 'konstruksi', '資材を決められた場所に置きます。', 'Meletakkan material di tempat yang ditentukan.'],
            ['工具', 'こうぐ', 'kougu', 'Perkakas / Alat Kerja', 'konstruksi', '工具が壊れていないか点検します。', 'Memeriksa apakah perkakas ada yang rusak.'],
            ['鉄筋', 'てっきん', 'tekkin', 'Besi Beton / Tulangan', 'konstruksi', '鉄筋を正確な間隔で組みます。', 'Merangkai besi beton dengan jarak yang tepat.'],
            ['型枠', 'かたわく', 'katawaku', 'Bekisting / Cetakan Beton', 'konstruksi', 'コンクリートを流す型枠を作ります。', 'Membuat bekisting untuk menuang beton.'],
            ['墜落', 'ついらく', 'tsuiraku', 'Jatuh dari Ketinggian', 'konstruksi', '墜落防止のためフックを掛けます。', 'Mengaitkan pengait untuk mencegah jatuh dari ketinggian.'],
            ['立入禁止', 'たちいりきんし', 'tachiiri kinshi', 'Dilarang Masuk', 'konstruksi', '立入禁止のロープを越えないでください。', 'Jangan melewati tali larangan masuk.'],
            ['運搬', 'うんぱん', 'unpan', 'Pengangkutan', 'konstruksi', '重い荷物は二人で運搬します。', 'Mengangkut barang berat berdua.'],
            ['溶接', 'ようせつ', 'yousetsu', 'Pengelasan', 'konstruksi', '溶接の火花に気をつけて作業します。', 'Bekerja hati-hati terhadap percikan las.'],
            ['指差し確認', 'ゆびさしかくにん', 'yubisashi kakunin', 'Cek Tunjuk Jari (Safety)', 'konstruksi', '作業前に指差し確認を行います。', 'Melakukan pengecekan tunjuk jari sebelum bekerja.'],
            ['熱中症', 'ねっちゅうしょう', 'necchuushou', 'Heatstroke / Sengatan Panas', 'konstruksi', '夏は水分をとって熱中症を防ぎます。', 'Saat musim panas, minum air untuk mencegah heatstroke.'],

            // === 5. PABRIK / MANUFAKTUR (20) ===
            ['検品', 'けんぴん', 'kenpin', 'Inspeksi Barang', 'pabrik', '完成した製品の検品をします。', 'Melakukan inspeksi pada produk jadi.'],
            ['不良品', 'ふりょうひん', 'furyouhin', 'Produk Cacat', 'pabrik', '不良品は別の箱に入れます。', 'Memasukkan produk cacat ke kotak terpisah.'],
            ['納期', 'のうき', 'nouki', 'Tenggat Pengiriman', 'pabrik', '納期に間に合うように作業します。', 'Bekerja agar tepat waktu sesuai tenggat pengiriman.'],
            ['製品', 'せいひん', 'seihin', 'Produk Jadi', 'pabrik', '製品に傷がないか目視で確認します。', 'Mengecek secara visual apakah produk tergores.'],
            ['部品', 'ぶひん', 'buhin', 'Komponen / Suku Cadang', 'pabrik', '必要な部品をラインに補充します。', 'Mengisi ulang komponen yang dibutuhkan ke lini produksi.'],
            ['組み立て', 'くみたて', 'kumitate', 'Perakitan', 'pabrik', '手順書どおりに部品を組み立てます。', 'Merakit komponen sesuai panduan kerja.'],
            ['梱包', 'こんぽう', 'konpou', 'Pengemasan / Packing', 'pabrik', '出荷前に製品を丁寧に梱包します。', 'Mengemas produk dengan rapi sebelum dikirim.'],
            ['出荷', 'しゅっか', 'shukka', 'Pengiriman Barang', 'pabrik', '午後の便でトラックへ出荷します。', 'Mengirim barang ke truk pada jadwal sore.'],
            ['在庫', 'ざいこ', 'zaiko', 'Stok / Persediaan', 'pabrik', '倉庫の在庫数を毎日数えます。', 'Menghitung jumlah stok gudang setiap hari.'],
            ['機械', 'きかい', 'kikai', 'Mesin', 'pabrik', '機械が動いているときは手を入れません。', 'Jangan memasukkan tangan saat mesin sedang menyala.'],
            ['異常', 'いじょう', 'ijou', 'Kelainan / Error Mesin', 'pabrik', '異常があったらすぐ停止ボタンを押します。', 'Jika ada kelainan, segera tekan tombol berhenti.'],
            ['非常停止', 'ひじょうていし', 'hijou teishi', 'Berhenti Darurat (E-Stop)', 'pabrik', '非常停止ボタンの位置を覚えておきます。', 'Mengingat letak tombol berhenti darurat.'],
            ['点検', 'てんけん', 'tenken', 'Pemeriksaan Rutin', 'pabrik', '始業前に設備の点検を行います。', 'Melakukan pemeriksaan peralatan sebelum mulai kerja.'],
            ['整理整頓', 'せいりせいとん', 'seiri seiton', 'Kerapian & Penataan (2S/5S)', 'pabrik', '工場内は常に整理整頓を心がけます。', 'Selalu menjaga kerapian dan penataan di dalam pabrik.'],
            ['品質', 'ひんしつ', 'hinshitsu', 'Kualitas / Mutu', 'pabrik', '高い品質を保つことが大切です。', 'Menjaga kualitas tinggi sangatlah penting.'],
            ['加工', 'かこう', 'kakou', 'Pemrosesan / Pengolahan', 'pabrik', '金属を専用の機械で加工します。', 'Memproses logam menggunakan mesin khusus.'],
            ['測定', 'そくてい', 'sokutei', 'Pengukuran', 'pabrik', 'ノギスで部品の厚さを測定します。', 'Mengukur ketebalan komponen dengan jangka sorong.'],
            ['倉庫', 'そうこ', 'souko', 'Gudang', 'pabrik', 'フォークリフトで倉庫へ運びます。', 'Membawa ke gudang dengan forklift.'],
            ['手順書', 'てじゅんしょ', 'tejunsho', 'SOP / Panduan Prosedur', 'pabrik', 'わからないときは手順書を確認します。', 'Jika tidak mengerti, mengecek buku panduan prosedur.'],
            ['保護具', 'ほごぐ', 'hogogu', 'Alat Pelindung Diri (APD)', 'pabrik', '決められた保護具を正しく着用します。', 'Memakai alat pelindung diri yang ditentukan dengan benar.'],

            // === 6. PERTANIAN (20) ===
            ['収穫', 'しゅうかく', 'shuukaku', 'Panen', 'pertanian', '秋にたくさんの野菜を収穫します。', 'Memanen banyak sayuran di musim gugur.'],
            ['種まき', 'たねまき', 'tanemaki', 'Menabur Benih', 'pertanian', '春になったら畑で種まきをします。', 'Saat musim semi menabur benih di ladang.'],
            ['水やり', 'みずやり', 'mizuyari', 'Menyiram Tanaman', 'pertanian', '朝と夕方にしっかり水やりをします。', 'Menyiram tanaman dengan baik pagi dan sore.'],
            ['肥料', 'ひりょう', 'hiryou', 'Pupuk', 'pertanian', '土に適切な量の肥料を混ぜます。', 'Mencampur pupuk dalam jumlah tepat ke tanah.'],
            ['農薬', 'のうやく', 'nouyaku', 'Pestisida', 'pertanian', '農薬をまくときはマスクを着けます。', 'Memakai masker saat menyemprot pestisida.'],
            ['雑草', 'ざっそう', 'zassou', 'Gulma / Rumput Liar', 'pertanian', '作物の周りの雑草を取り除きます。', 'Mencabut rumput liar di sekitar tanaman.'],
            ['ビニールハウス', 'びにーるはうす', 'biniiru hausu', 'Rumah Kaca Plastik', 'pertanian', 'ビニールハウスの温度を管理します。', 'Mengatur suhu di dalam rumah kaca plastik.'],
            ['畑', 'はたけ', 'hatake', 'Ladang / Kebun Sayur', 'pertanian', '朝から広い畑で作業します。', 'Bekerja di ladang luas sejak pagi.'],
            ['田んぼ', 'たんぼ', 'tanbo', 'Sawah', 'pertanian', '五月に田んぼで田植えを行います。', 'Menanam padi di sawah pada bulan Mei.'],
            ['苗', 'なえ', 'nae', 'Bibit Tanaman', 'pertanian', 'トマトの苗を傷つけないように植えます。', 'Menanam bibit tomat tanpa merusaknya.'],
            ['剪定', 'せんてい', 'sentei', 'Pemangkasan Cabang', 'pertanian', '果樹の枝をハサミで剪定します。', 'Memangkas ranting pohon buah dengan gunting.'],
            ['選別', 'せんべつ', 'senbetsu', 'Penyortiran', 'pertanian', '大きさごとに野菜を選別します。', 'Menyortir sayuran berdasarkan ukurannya.'],
            ['箱詰め', 'はこづめ', 'hakozume', 'Pengepakan ke Kardus', 'pertanian', '収穫したいちごを丁寧に箱詰めします。', 'Mengemas stroberi hasil panen ke kotak dengan rapi.'],
            ['土壌', 'どじょう', 'dojou', 'Tanah Pertanian', 'pertanian', '良い作物のために土壌を整えます。', 'Menyiapkan kondisi tanah demi hasil panen yang baik.'],
            ['害虫', 'がいちゅう', 'gaichuu', 'Hama Serangga', 'pertanian', '葉に害虫がついていないか見ます。', 'Memeriksa apakah ada hama serangga pada daun.'],
            ['耕す', 'たがやす', 'tagayasu', 'Membajak / Menggemburkan', 'pertanian', 'トラクターで畑の土を耕します。', 'Menggemburkan tanah ladang dengan traktor.'],
            ['畜産', 'ちくさん', 'chikusan', 'Peternakan', 'pertanian', '畜産の仕事では動物の健康を見ます。', 'Dalam pekerjaan peternakan, memantau kesehatan hewan.'],
            ['飼料', 'しりょう', 'shiryou', 'Pakan Ternak', 'pertanian', '決まった時間に牛へ飼料を与えます。', 'Memberikan pakan kepada sapi tepat waktu.'],
            ['搾乳', 'さくにゅう', 'sakunyuu', 'Pemerahan Susu', 'pertanian', '毎朝早くに牛の搾乳を行います。', 'Memerah susu sapi setiap pagi hari.'],
            ['換気', 'かんき', 'kanki', 'Ventilasi Udara', 'pertanian', 'ハウスの窓を開けて換気します。', 'Membuka jendela rumah kaca untuk ventilasi udara.'],

            // === 7. PERHOTELAN (20) ===
            ['予約', 'よやく', 'yoyaku', 'Reservasi / Pemesanan', 'perhotelan', 'お客様の予約を確認します。', 'Memeriksa reservasi pelanggan.'],
            ['受付', 'うけつけ', 'uketsuke', 'Resepsionis / Meja Depan', 'perhotelan', 'フロントの受付でお名前を伺います。', 'Menanyakan nama tamu di meja resepsionis.'],
            ['チェックイン', 'ちぇっくいん', 'chekkuin', 'Check-in', 'perhotelan', 'チェックインは午後三時からです。', 'Waktu check-in mulai pukul tiga sore.'],
            ['チェックアウト', 'ちぇっくあうと', 'chekkuauto', 'Check-out', 'perhotelan', 'チェックアウト時に鍵をお預かりします。', 'Menerima kunci saat tamu check-out.'],
            ['客室', 'きゃくしつ', 'kyakushitsu', 'Kamar Tamu', 'perhotelan', '客室のアメニティをすべて補充します。', 'Melengkapi seluruh perlengkapan di kamar tamu.'],
            ['案内', 'あんない', 'annai', 'Mengantar / Memandu', 'perhotelan', 'エレベーターまでお客様をご案内します。', 'Memandu tamu sampai ke lift.'],
            ['荷物', 'にもつ', 'nimotsu', 'Bagasi / Barang Bawaan', 'perhotelan', '重いお荷物をお部屋までお運びします。', 'Membawakan bagasi berat hingga ke kamar tamu.'],
            ['宿泊', 'しゅくはく', 'shukuhaku', 'Menginap', 'perhotelan', '二泊三日のご宿泊ですね。', 'Menginap selama dua malam tiga hari, benar ya?'],
            ['空室', 'くうしつ', 'kuushitsu', 'Kamar Kosong', 'perhotelan', '今夜の空室状況をお調べいたします。', 'Saya akan mengecek ketersediaan kamar malam ini.'],
            ['満室', 'まんしつ', 'manshitsu', 'Kamar Penuh', 'perhotelan', 'あいにく本日は満室でございます。', 'Mohon maaf, hari ini semua kamar sudah penuh.'],
            ['ベッドメイク', 'べっどめいく', 'beddomeiku', 'Merapikan Tempat Tidur', 'perhotelan', 'シワがないようにベッドメイクします。', 'Merapikan tempat tidur tanpa ada kerutan.'],
            ['浴衣', 'ゆかた', 'yukata', 'Yukata (Baju Santai Hotel)', 'perhotelan', 'クローゼットに浴衣をご用意しています。', 'Yukata telah disiapkan di dalam lemari.'],
            ['大浴場', 'だいよくじょう', 'daiyokujou', 'Pemandian Umum Besar', 'perhotelan', '大浴場は夜十二時までご利用いただけます。', 'Pemandian umum buka hingga pukul 12 malam.'],
            ['朝食', 'ちょうしょく', 'choushoku', 'Sarapan', 'perhotelan', '朝食会場は一階のレストランです。', 'Tempat sarapan ada di restoran lantai satu.'],
            ['忘れ物', 'わすれもの', 'wasuremono', 'Barang Tertinggal', 'perhotelan', '客室に忘れ物がないか確認します。', 'Memeriksa apakah ada barang tertinggal di kamar.'],
            ['両替', 'りょうがえ', 'ryougae', 'Penukaran Uang', 'perhotelan', 'フロントで外貨の両替ができます。', 'Penukaran mata uang asing tersedia di resepsionis.'],
            ['禁煙', 'きんえん', 'kinen', 'Bebas Rokok (Non-Smoking)', 'perhotelan', '禁煙ルームをご希望でしょうか。', 'Apakah Anda menginginkan kamar bebas rokok?'],
            ['領収書', 'りょうしゅうしょ', 'ryoushuusho', 'Kuitansi / Struk Resmi', 'perhotelan', '領収書を発行いたします。', 'Saya akan menerbitkan kuitansinya.'],
            ['館内', 'かんない', 'kannai', 'Area Dalam Gedung Hotel', 'perhotelan', '館内では無料Wi-Fiが使えます。', 'Wi-Fi gratis dapat digunakan di dalam hotel.'],
            ['おもてなし', 'おもてなし', 'omotenashi', 'Keramahtamahan Khas Jepang', 'perhotelan', '心を込めたおもてなしを大切にします。', 'Mengutamakan pelayanan ramah sepenuh hati.'],

            // === 8. KEBERSIHAN GEDUNG (20) ===
            ['清掃', 'せいそう', 'seisou', 'Pembersihan', 'kebersihan', 'ロビーの清掃を丁寧に行います。', 'Membersihkan area lobi dengan teliti.'],
            ['洗剤', 'せんざい', 'senzai', 'Deterjen / Cairan Pembersih', 'kebersihan', '汚れに合わせて洗剤を選びます。', 'Memilih cairan pembersih sesuai jenis noda.'],
            ['雑巾', 'ぞうきん', 'zoukin', 'Kain Lap', 'kebersihan', '雑巾を固く絞ってから拭きます。', 'Memeras kain lap hingga kesat sebelum mengelap.'],
            ['モップ', 'もっぷ', 'moppu', 'Pel Lantai (Mop)', 'kebersihan', '廊下をモップで奥から手前へ拭きます。', 'Mengepel lorong dari bagian dalam ke depan.'],
            ['掃除機', 'そうじき', 'soujiki', 'Penyedot Debu (Vacuum)', 'kebersihan', 'カーペットのゴミを掃除機で吸います。', 'Menyedot debu di karpet dengan penyedot debu.'],
            ['ゴミ分別', 'ごみぶんべつ', 'gomi bunbetsu', 'Pemilahan Sampah', 'kebersihan', '燃えるゴミと資源ゴミを分別します。', 'Memilah sampah mudah terbakar dan daur ulang.'],
            ['除菌', 'じょきん', 'jokin', 'Sterilisasi / Pembasmian Kuman', 'kebersihan', 'ドアノブを毎日除菌します。', 'Mensterilkan gagang pintu setiap hari.'],
            ['換気', 'かんき', 'kanki', 'Ventilasi Udara', 'kebersihan', '強い洗剤を使うときは必ず換気します。', 'Saat memakai pembersih kuat, wajib membuka ventilasi.'],
            ['汚れ', 'よごれ', 'yogore', 'Kotoran / Noda', 'kebersihan', 'ガラスの手あかや汚れを落とします。', 'Menghilangkan bekas jari dan noda di kaca.'],
            ['ほこり', 'ほこり', 'hokori', 'Debu', 'kebersihan', '棚の上のほこりをきれいに拭き取ります。', 'Mengelap bersih debu di atas rak.'],
            ['床', 'ゆか', 'yuka', 'Lantai', 'kebersihan', 'ワックスを塗って床をピカピカにします。', 'Mengoleskan wax agar lantai mengilap.'],
            ['手すり', 'てすり', 'tesuri', 'Pegangan Tangga', 'kebersihan', '階段の手すりを端まで拭き上げます。', 'Mengelap pegangan tangga hingga ujung.'],
            ['便器', 'べんき', 'benki', 'Kloset / Toilet', 'kebersihan', '専用ブラシで便器の中を洗います。', 'Mencuci bagian dalam kloset dengan sikat khusus.'],
            ['鏡', 'かがみ', 'kagami', 'Cermin', 'kebersihan', '洗面台の鏡を水滴が残らないよう拭きます。', 'Mengelap cermin wastafel tanpa menyisakan tetes air.'],
            ['ゴム手袋', 'ごむてぶくろ', 'gomu tebukuro', 'Sarung Tangan Karet', 'kebersihan', '手荒れ防止のためゴム手袋をはめます。', 'Memakai sarung tangan karet agar tangan tidak iritasi.'],
            ['バケツ', 'ばけつ', 'baketsu', 'Ember', 'kebersihan', 'バケツに水と洗剤を適量入れます。', 'Mengisi ember dengan air dan pembersih secukupnya.'],
            ['清掃中', 'せいそうちゅう', 'seisouchuu', 'Sedang Dibersihkan', 'kebersihan', '入口に「清掃中」の看板を置きます。', 'Meletakkan papan "Sedang Dibersihkan" di pintu masuk.'],
            ['補充', 'ほじゅう', 'hojuu', 'Pengisian Ulang (Refill)', 'kebersihan', 'トイレットペーパーと石けんを補充します。', 'Mengisi ulang tisu toilet dan sabun.'],
            ['水気', 'みずけ', 'mizuke', 'Kelembapan / Sisa Air', 'kebersihan', '滑り防止のため床の水気を拭き取ります。', 'Mengelap sisa air di lantai agar tidak licin.'],
            ['巡回', 'じゅんかい', 'junkai', 'Patroli Kebersihan', 'kebersihan', '一時間ごとにトイレを巡回して確認します。', 'Berpatroli mengecek toilet setiap satu jam.'],

            // === 9. PERIKANAN (20) ===
            ['漁港', 'ぎょこう', 'gyokou', 'Pelabuhan Ikan', 'perikanan', '朝早く漁港に船が戻ります。', 'Kapal kembali ke pelabuhan ikan pagi-pagi sekali.'],
            ['漁船', 'ぎょせん', 'gyosen', 'Kapal Nelayan', 'perikanan', '漁船の安全設備を出航前に点検します。', 'Memeriksa alat keselamatan kapal sebelum berlayar.'],
            ['網', 'あみ', 'ami', 'Jaring Ikan', 'perikanan', '破れた網がないか丁寧に修理します。', 'Memperbaiki jaring yang robek dengan teliti.'],
            ['養殖', 'ようしょく', 'youshoku', 'Budidaya Perikanan', 'perikanan', 'きれいな海で魚や貝を養殖しています。', 'Membudidayakan ikan dan kerang di laut yang bersih.'],
            ['水揚げ', 'みずあげ', 'mizuage', 'Pendaratan Hasil Tangkapan', 'perikanan', '獲れた魚を港で素早く水揚げします。', 'Mendaratkan ikan hasil tangkapan dengan cepat di pelabuhan.'],
            ['鮮度', 'せんど', 'sendo', 'Kesegaran Ikan', 'perikanan', '氷を使って魚の鮮度を保ちます。', 'Menjaga kesegaran ikan menggunakan es.'],
            ['救命胴衣', 'きゅうめいどうい', 'kyuumei doui', 'Jaket Pelampung (Life Jacket)', 'perikanan', '船の上では必ず救命胴衣を着用します。', 'Di atas kapal wajib mengenakan jaket pelampung.'],
            ['出航', 'しゅっこう', 'shukkou', 'Berangkat Berlayar', 'perikanan', '天気予報を確認してから出航します。', 'Berangkat berlayar setelah mengecek prakiraan cuaca.'],
            ['帰港', 'きこう', 'kikou', 'Kembali ke Pelabuhan', 'perikanan', '夕方五時ごろに港へ帰港します。', 'Kembali ke pelabuhan sekitar pukul lima sore.'],
            ['選別', 'せんべつ', 'senbetsu', 'Pemilahan Ikan', 'perikanan', '魚の種類と大きさごとに選別します。', 'Memilah ikan berdasarkan jenis dan ukurannya.'],
            ['ロープ', 'ろーぷ', 'roopu', 'Tali Tambang Kapal', 'perikanan', '船が動かないようにロープをしっかり結びます。', 'Mengikat tali dengan kuat agar kapal tidak bergeser.'],
            ['波', 'なみ', 'nami', 'Ombak / Gelombang', 'perikanan', '波が高い日は出航を中止します。', 'Saat ombak tinggi, keberangkatan dibatalkan.'],
            ['いけす', 'いけす', 'ikesu', 'Keramba / Kolam Ikan Hidup', 'perikanan', 'いけすの魚に毎日エサをあげます。', 'Memberi makan ikan di keramba setiap hari.'],
            ['氷', 'こおり', 'koori', 'Es Pendingin', 'perikanan', '発泡スチロールの箱に氷と魚を入れます。', 'Memasukkan es dan ikan ke dalam kotak styrofoam.'],
            ['長靴', 'ながぐつ', 'nagagutsu', 'Sepatu Bot Anti-Air', 'perikanan', '滑りにくい長靴を履いて作業します。', 'Bekerja memakai sepatu bot anti-selip.'],
            ['カッパ', 'かっぱ', 'kappa', 'Jas Hujan Kerja Laut', 'perikanan', '波しぶきを防ぐためカッパを着ます。', 'Memakai jas hujan kerja untuk menahan cipratan ombak.'],
            ['貝', 'かい', 'kai', 'Kerang', 'perikanan', 'ホタテや牡蠣などの貝を収穫します。', 'Memanen kerang seperti scallop dan tiram.'],
            ['海藻', 'かいそう', 'kaisou', 'Rumput Laut', 'perikanan', 'わかめや昆布などの海藻を乾燥させます。', 'Mengeringkan rumput laut seperti wakame dan kombu.'],
            ['計量', 'けいりょう', 'keiryou', 'Penimbangan Berat', 'perikanan', '出荷前に魚の重さを正確に計量します。', 'Menimbang berat ikan dengan akurat sebelum dikirim.'],
            ['水産加工', 'すいさんかこう', 'suisan kakou', 'Pengolahan Hasil Laut', 'perikanan', '工場で新鮮な魚の水産加工を行います。', 'Melakukan pengolahan hasil laut segar di pabrik.'],
        ];

        $coreKeys = [];
        $rows = [];
        foreach ($seedData as $d) {
            $coreKeys[$d[0] . "\0" . $d[4]] = true;
            $rows[] = [
                'word' => $d[0],
                'reading' => $d[1],
                'mora_count' => min(255, count(Kotoba::tokenizeKanaMora($d[1]))),
                'romaji' => $d[2],
                'meaning' => $d[3],
                'category' => $d[4],
                'example_jp' => $d[5],
                'example_len' => Kotoba::computeExampleLength($d[5], $d[6]),
                'example_id' => $d[6],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('kotobas')->upsert(
            $rows,
            ['word', 'category'],
            ['reading', 'mora_count', 'romaji', 'meaning', 'example_jp', 'example_len', 'example_id', 'is_active', 'updated_at']
        );

        // Bulk JMdict SSW + extensive Daily (Harian) corpus (~30,361+ authentic Japanese words)
        $bulkPath = database_path('seeders/data/kotoba_bulk.json');
        if (is_file($bulkPath)) {
            $decoded = json_decode((string) file_get_contents($bulkPath), true);
            if (is_array($decoded)) {
                $chunk = [];
                foreach ($decoded as $entry) {
                    if (! is_array($entry) || count($entry) < 4) {
                        continue;
                    }
                    $word = mb_substr(trim((string) $entry[0]), 0, 60);
                    $reading = mb_substr(trim((string) $entry[1]), 0, 120);
                    $meaning = mb_substr(trim((string) $entry[2]), 0, 255);
                    $cat = trim((string) $entry[3]);
                    $exJp = mb_substr(trim((string) ($entry[4] ?? '')), 0, 300);
                    $exId = mb_substr(trim((string) ($entry[5] ?? '')), 0, 300);

                    if ($word === '' || $reading === '' || $meaning === '' || ! in_array($cat, Kotoba::CATEGORIES, true)) {
                        continue;
                    }

                    // Preserve the 180 hand-curated core SSW entries verbatim
                    if (isset($coreKeys[$word . "\0" . $cat])) {
                        continue;
                    }

                    $romaji = mb_substr(KanaRomaji::toRomaji($reading), 0, 140);
                    if ($romaji === '') {
                        $romaji = mb_substr($reading, 0, 140);
                    }

                    $chunk[] = [
                        'word' => $word,
                        'reading' => $reading,
                        'mora_count' => min(255, count(Kotoba::tokenizeKanaMora($reading))),
                        'romaji' => $romaji,
                        'meaning' => $meaning,
                        'category' => $cat,
                        'example_jp' => $exJp !== '' ? $exJp : null,
                        'example_len' => Kotoba::computeExampleLength($exJp, $exId),
                        'example_id' => $exId !== '' ? $exId : null,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    if (count($chunk) >= 1000) {
                        DB::table('kotobas')->upsert(
                            $chunk,
                            ['word', 'category'],
                            ['reading', 'mora_count', 'romaji', 'meaning', 'example_jp', 'example_len', 'example_id', 'is_active', 'updated_at']
                        );
                        $chunk = [];
                    }
                }

                if ($chunk !== []) {
                    DB::table('kotobas')->upsert(
                        $chunk,
                        ['word', 'category'],
                        ['reading', 'mora_count', 'romaji', 'meaning', 'example_jp', 'example_len', 'example_id', 'is_active', 'updated_at']
                    );
                }
            }
        }

        Kotoba::bustCaches();
    }
}
