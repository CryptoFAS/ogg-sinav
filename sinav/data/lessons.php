<?php
return [

/* ══════════════════════════════════════════════════════════
   HUKUK
══════════════════════════════════════════════════════════ */
'hukuk' => [
  'title' => 'Hukuki Bilgiler',
  'icon'  => '⚖️',
  'color' => '#3498db',
  'sections' => [

    [
      'title' => '5188 Sayılı Kanun — Temel Hükümler',
      'type'  => 'text',
      'content' => '
        <p><strong>5188 Sayılı Özel Güvenlik Hizmetlerine Dair Kanun</strong>, 2004 yılında yürürlüğe girmiş olup Türkiye\'de özel güvenlik sektörünü düzenleyen temel kanundur.</p>
        <p><strong>Kanunun Amacı:</strong> Kamu güvenliğini tamamlayıcı nitelikte, kişilerin ve kuruluşların özel güvenlik ihtiyaçlarını karşılamaktır.</p>
        <ul>
          <li>Özel güvenlik şirketi kurmak için <strong>İçişleri Bakanlığı onayı</strong> gerekir.</li>
          <li>Her il için <strong>ayrı izin belgesi</strong> alınması zorunludur (Valilik verir).</li>
          <li>Özel güvenlik görevlisi kimlik kartı <strong>5 yıl</strong> geçerlidir.</li>
          <li>Silah taşıma izni de <strong>5 yılda bir</strong> yenilenir.</li>
        </ul>',
    ],

    [
      'title' => 'Özel Güvenlik Görevlisi Olma Şartları',
      'type'  => 'table',
      'headers' => ['Şart', 'Detay'],
      'rows' => [
        ['Yaş', 'En az 18 yaşında olmak'],
        ['Vatandaşlık', 'T.C. vatandaşı olmak'],
        ['Eğitim', 'En az ilkokul mezunu'],
        ['Sağlık', 'Görevini yapmasına engel bir hastalık bulunmamak'],
        ['Sabıka', 'Belirli suçlardan mahkûm olmamak'],
        ['Askerlik', 'Askerliğini yapmış olmak (erkekler için)'],
        ['Eğitim kursu', 'Temel eğitim kursu (120 saat) başarıyla tamamlamak'],
        ['Sınav', 'MEB tarafından yapılan sınavı geçmek (70 ve üzeri)'],
      ],
    ],

    [
      'title' => 'Görev ve Yetkiler',
      'type'  => 'cards',
      'items' => [
        ['icon'=>'🛑', 'title'=>'Durdurma & Sorgulama', 'text'=>'Görev alanında şüpheli gördüğü kişiyi durdurabilir, kimliğini sorabilir. Kişi kimliğini bildirmekle yükümlüdür.'],
        ['icon'=>'🔍', 'title'=>'Üst & Araç Araması', 'text'=>'Rıza olmadan üst araması YAPAMAZ. Araç araması için ya rıza ya da genel kolluğun talebi gerekir. El dedektörü ve X-ray kullanılabilir.'],
        ['icon'=>'🤝', 'title'=>'Yakalama', 'text'=>'Suçüstü yakaladığı kişiyi gözaltına alabilir. En geç 1 saat içinde genel kolluk kuvvetlerine teslim etmek zorundadır.'],
        ['icon'=>'⛓️', 'title'=>'Kelepçe', 'text'=>'Kaçma, kendine veya başkasına zarar verme riski varsa kelepçe kullanılabilir. Zorunluluk olmadan kullanılamaz.'],
        ['icon'=>'🚪', 'title'=>'Alan Koruma', 'text'=>'Görev alanına girişi kontrol edebilir, tehlikeli gördüğü kişi ya da araçları alana almayabilir.'],
        ['icon'=>'📋', 'title'=>'Olay Raporu', 'text'=>'Her olayı yazılı olarak kayıt altına alır ve bağlı olduğu güvenlik amirine ve işverene teslim eder.'],
      ],
    ],

    [
      'title' => 'Silah Kullanma Şartları',
      'type'  => 'alert',
      'color' => 'danger',
      'content' => '
        <p>Özel güvenlik görevlisi <strong>yalnızca aşağıdaki durumlarda</strong> silah kullanabilir:</p>
        <ul>
          <li><strong>Meşru müdafaa:</strong> Kendisine veya koruduğu kişiye yönelik haksız bir saldırıya karşı, orantılı biçimde savunma</li>
          <li><strong>Zorunluluk hali:</strong> Başka türlü önlenemeyen ağır tehlike durumu</li>
          <li><strong>Kaçan yakalı:</strong> Suçüstü yakaladığı kişi kaçıyorsa ve yakalama başka türlü mümkün değilse</li>
        </ul>
        <p>⚠️ Silah kullanmadan önce <strong>uyarı</strong> yapılması zorunludur (kaçma durumu hariç).</p>',
    ],

    [
      'title' => 'Yasak ve Sınırlamalar',
      'type'  => 'list',
      'color' => 'warning',
      'items' => [
        'Görev alanı dışında silah taşıyamaz (ayrı ruhsat gerekir)',
        'Alkol veya uyuşturucu madde kullanarak göreve gelemez',
        'Grev yapan işçilere yasal grevde müdahale edemez',
        'Kişileri keyfi olarak alıkoyamaz',
        'Üniforma ve kimlik kartı olmadan görev yapamaz',
        'İzin belgesi olmayan kurum adına çalışamaz',
        'Arama yaparken aynı cinsiyetten personel kullanmak zorundadır',
      ],
    ],

    [
      'title' => 'TCK\'ya Göre Önemli Kavramlar',
      'type'  => 'accordion',
      'items' => [
        [
          'title' => 'Meşru Müdafaa (Md. 25)',
          'text'  => 'Bir hakka yönelik haksız saldırıyı def etmek için zorunlu olan savunma eylemi suç sayılmaz. Üç şart gerekir: Saldırı haksız olmalı, devam ediyor olmalı, savunma orantılı olmalı.',
        ],
        [
          'title' => 'Zorunluluk Hali (Istırar Hali, Md. 25/2)',
          'text'  => 'Kendisinin veya başkasının ağır tehlikeden kurtarılması için başka çare bulunmaması durumunda zorunlu eylem suç sayılmaz.',
        ],
        [
          'title' => 'Haksız Tahrik (Md. 29)',
          'text'  => 'Haksız bir fiilin meydana getirdiği hiddet veya şiddetli elemin etkisiyle suç işlenmesi hâlinde ceza indirimi uygulanır.',
        ],
        [
          'title' => 'Görevi Kötüye Kullanma (Md. 257)',
          'text'  => 'Özel güvenlik görevlisi yetkisini aşarsa veya kötüye kullanırsa hem TCK hem 5188 sayılı Kanun kapsamında yargılanır.',
        ],
      ],
    ],

    [
      'title' => 'PVSK — 2559 Sayılı Polis Vazife ve Salahiyet Kanunu',
      'type'  => 'text',
      'content' => '
        <p>Polis Vazife ve Salahiyet Kanunu (2559), özel güvenlik görevlileri için dolaylı olarak önemlidir. Özel güvenlik personeli bu kanunla değil 5188 ile yetklendirilmiş olsa da polis yetkilerini anlayarak sınırlarını bilmesi gerekir.</p>
        <ul>
          <li>Polis; durdurma, sorgulama, arama, el koyma yetkisine sahiptir.</li>
          <li>Özel güvenlik bu yetkilerin <strong>yalnızca sınırlı kısmını</strong> kullanabilir.</li>
          <li>Genel kolluğun müdahalesi gerektiğinde <strong>derhal bildirim</strong> yapılmalıdır.</li>
        </ul>',
    ],

    [
      'title' => 'İdari Cezalar',
      'type'  => 'table',
      'headers' => ['İhlal', 'Ceza', 'Veren Makam'],
      'rows' => [
        ['İzinsiz faaliyet', 'Faaliyetin durdurulması + İdari para cezası', 'Valilik'],
        ['Kimlik taşımama', 'Uyarı + Para cezası', 'Valilik'],
        ['Alkollü görev', 'Para cezası + Görevden uzaklaştırma', 'İşveren/Valilik'],
        ['Yetkisiz silah taşıma', 'Silaha el koyma + Para cezası', 'Emniyet/Valilik'],
        ['Arama ihlali', 'Para cezası', 'Valilik'],
      ],
    ],

  ],
],

/* ══════════════════════════════════════════════════════════
   İLK YARDIM
══════════════════════════════════════════════════════════ */
'ilkyardim' => [
  'title' => 'İlk Yardım',
  'icon'  => '🏥',
  'color' => '#e74c3c',
  'sections' => [

    [
      'title' => 'İlk Yardımın Temel İlkeleri',
      'type'  => 'text',
      'content' => '
        <p><strong>İlk yardım</strong>; tıbbi yardım gelene kadar hayatı korumak, durumun kötüleşmesini önlemek ve iyileşmeye katkıda bulunmak amacıyla uygulanan temel müdahaledir.</p>
        <div style="background:rgba(231,76,60,0.1);border:1px solid #e74c3c;border-radius:8px;padding:1rem;margin-top:0.75rem">
          <strong>Öncelik Sırası (Triage):</strong>
          <ol style="margin-top:0.5rem">
            <li>Ortam güvenliğini sağla</li>
            <li>112\'yi ara</li>
            <li>Hayati tehlikeyi değerlendir</li>
            <li>Temel yaşam desteği başlat</li>
          </ol>
        </div>',
    ],

    [
      'title' => 'Bilinç Değerlendirmesi — AVPU Skalası',
      'type'  => 'table',
      'headers' => ['Harf', 'Anlam', 'Ne Yapılır?'],
      'rows' => [
        ['A — Alert', 'Uyanık ve çevresinin farkında', 'Durumu değerlendir, 112 ara'],
        ['V — Voice', 'Sese yanıt veriyor', 'Sesle iletişimi sürdür, 112 ara'],
        ['P — Pain', 'Sadece ağrıya tepki veriyor', 'Yan yatır, hava yolunu aç, 112 ara'],
        ['U — Unresponsive', 'Hiç yanıt yok', 'Hemen KPR başlat, 112 ara'],
      ],
    ],

    [
      'title' => 'Temel Yaşam Desteği (KPR / CPR)',
      'type'  => 'steps',
      'items' => [
        ['num'=>'1', 'title'=>'Güvenlik', 'text'=>'Ortamın güvenliğini kontrol et. Kendini tehlikeye atma.'],
        ['num'=>'2', 'title'=>'Tepki Kontrolü', 'text'=>'Kişinin omzuna dokun ve bağır: "İyi misiniz?" Yanıt yok → harekete geç.'],
        ['num'=>'3', 'title'=>'Yardım Çağır', 'text'=>'112\'yi ara veya başkasına ara dedirt. AED (defibrilatör) getirt.'],
        ['num'=>'4', 'title'=>'Hava Yolu', 'text'=>'Başı geri yatır, çeneyi kaldır. Ağzına bak — yabancı cisim varsa çıkar.'],
        ['num'=>'5', 'title'=>'Solunum Kontrolü', 'text'=>'10 saniye boyunca bak-dinle-hisset. Nefes almıyorsa veya normal değilse KPR başlat.'],
        ['num'=>'6', 'title'=>'Göğüs Kompresyonu', 'text'=>'Her iki elin topuğunu göğüs ortasına yerleştir. 5-6 cm derinlikte, dakikada 100-120 hızında 30 baskı yap.'],
        ['num'=>'7', 'title'=>'Yapay Solunum', 'text'=>'2 kurtarma solunumu ver (ağızdan ağıza). Her nefes ~1 saniye, göğsün kalktığını gör.'],
        ['num'=>'8', 'title'=>'Devam Et', 'text'=>'30 kompresyon : 2 solunum döngüsüne ambulans gelene kadar devam et.'],
      ],
    ],

    [
      'title' => 'Kanama Kontrolü',
      'type'  => 'cards',
      'items' => [
        ['icon'=>'🩸', 'title'=>'Arteriyel Kanama', 'text'=>'Parlak kırmızı, kalp atışıyla fışkırır. En tehlikeli tür. Direkt baskı + turnike.'],
        ['icon'=>'🩸', 'title'=>'Venöz Kanama', 'text'=>'Koyu kırmızı, sürekli ve ağır akar. Direkt baskı ile kontrol edilir.'],
        ['icon'=>'🩸', 'title'=>'Kılcal Damar', 'text'=>'Hafif sızma tarzında. Temiz bez + baskı yeterlidir.'],
      ],
    ],

    [
      'title' => 'Turnike (Baskı Bandajı) Uygulama Kuralları',
      'type'  => 'alert',
      'color' => 'warning',
      'content' => '
        <ul>
          <li>Turnike <strong>yara üzerine değil</strong>, yaranın 5-7 cm üstüne uygulanır.</li>
          <li>Uygulama saati <strong>mutlaka not edilir.</strong></li>
          <li>Her <strong>30 dakikada bir 1-2 dakika</strong> gevşetilir.</li>
          <li>Turnike bir kez uygulandıktan sonra <strong>kendin çıkarma</strong> — tıbbi ekip çıkarır.</li>
        </ul>',
    ],

    [
      'title' => 'Kırık Tespiti ve İlk Yardım',
      'type'  => 'table',
      'headers' => ['Belirti', 'Yapılacak', 'Yapılmayacak'],
      'rows' => [
        ['Ağrı, şişlik, morluk', 'Hareketsiz tut', 'Kırığı düzeltmeye çalışma'],
        ['Deformite (şekil bozukluğu)', 'Atel ile sabitle', 'Masaj yapma'],
        ['Hareket kısıtlılığı', '112\'yi ara', 'Sıcak uygulama'],
        ['Açık kırıkta yara', 'Temiz bezle kapat', 'Kemiği içeri itme'],
      ],
    ],

    [
      'title' => 'Yanık İlk Yardımı',
      'type'  => 'cards',
      'items' => [
        ['icon'=>'🌊', 'title'=>'Soğut', 'text'=>'15-20 dakika ılık (soğuk değil!) akarsuda beklet. Buz KULLANMA.'],
        ['icon'=>'🧣', 'title'=>'Ört', 'text'=>'Temiz, kuru, yanmayan örtü veya streç film ile kapat.'],
        ['icon'=>'🚑', 'title'=>'112 Ara', 'text'=>'Geniş yanıklarda (el ayasından büyük), yüz-el-bacak yanıklarında, kimyasal yanıklarda mutlaka ara.'],
        ['icon'=>'🚫', 'title'=>'Yapılmayacaklar', 'text'=>'Diş macunu, yağ, krem, tereyağı, kolonya SÜRME. Kabarcıkları patlatma.'],
      ],
    ],

    [
      'title' => 'Şok Belirtileri ve Tedavisi',
      'type'  => 'text',
      'content' => '
        <p><strong>Şok:</strong> Dolaşım yetersizliği nedeniyle organlara yeterli kan gitmemesi durumudur.</p>
        <p><strong>Belirtiler:</strong> Solukluk, terleme, hızlı ve zayıf nabız, hızlı solunum, bilinç değişikliği, susuzluk hissi.</p>
        <p><strong>İlk Yardım:</strong></p>
        <ul>
          <li>Kişiyi yatır, bacaklarını 30-45 cm kaldır (şok pozisyonu)</li>
          <li>Üzerini ört, ısıtmaya çalış</li>
          <li>Ağızdan hiçbir şey verme</li>
          <li>112\'yi ara, sürekli izle</li>
        </ul>
        <p>⚠️ Kafa veya omurga travması şüphesinde bacak kaldırma yapma!</p>',
    ],

    [
      'title' => 'Heimlich Manevrası (Hava Yolu Tıkanması)',
      'type'  => 'steps',
      'items' => [
        ['num'=>'1', 'title'=>'Tespit Et', 'text'=>'Kişi konuşamıyor, nefes alamıyor, boğazını tutuyor → hava yolu tıkalı.'],
        ['num'=>'2', 'title'=>'Pozisyon', 'text'=>'Arkasında dur, beline gel.'],
        ['num'=>'3', 'title'=>'El Pozisyonu', 'text'=>'Bir yumruk yap, baş parmak tarafını göbek ile göğüs kemiği arasına koy.'],
        ['num'=>'4', 'title'=>'Baskı', 'text'=>'Diğer elle kavra. İçe ve yukarıya doğru güçlü baskılar yap. Cisim çıkana kadar tekrarla.'],
        ['num'=>'5', 'title'=>'Bebek/Hamile', 'text'=>'1 yaş altı: sırt vurması + göğüs baskısı. Hamile: göğüs baskısı.'],
      ],
    ],

  ],
],

/* ══════════════════════════════════════════════════════════
   YANGIN
══════════════════════════════════════════════════════════ */
'yangin' => [
  'title' => 'Yangın Bilgisi',
  'icon'  => '🔥',
  'color' => '#e67e22',
  'sections' => [

    [
      'title' => 'Yangın Üçgeni — Yanmanın Şartları',
      'type'  => 'text',
      'content' => '
        <div style="text-align:center;margin:1rem 0">
          <div style="display:inline-block;background:rgba(231,76,60,0.1);border:2px solid #e74c3c;border-radius:12px;padding:1.5rem 2rem;font-size:1.1rem">
            🔥 <strong>YANMA = Yakıt + Oksijen + Isı</strong>
          </div>
        </div>
        <p>Yangını söndürmek için bu üçten <strong>birini ortadan kaldırmak</strong> yeterlidir:</p>
        <ul>
          <li><strong>Yakıtı yok et:</strong> Yanıcı maddeyi uzaklaştır (boğma söndürücü)</li>
          <li><strong>Oksijeni kes:</strong> Havayı kes (örtü, köpük)</li>
          <li><strong>Isıyı düşür:</strong> Soğut (su)</li>
        </ul>',
    ],

    [
      'title' => 'Yangın Sınıfları ve Söndürme Yöntemleri',
      'type'  => 'table',
      'headers' => ['Sınıf', 'Yanıcı Madde', 'Örnek', 'Söndürücü'],
      'rows' => [
        ['A', 'Katı organik maddeler', 'Odun, kağıt, kumaş', 'Su, kuru kimyevi toz'],
        ['B', 'Sıvı yanıcı maddeler', 'Benzin, yağ, boya', 'Köpük, kuru kimyevi toz, CO₂'],
        ['C', 'Gaz yangınları', 'Doğalgaz, LPG, asetilen', 'Kuru kimyevi toz (önce gazı kes!)'],
        ['D', 'Metal yangınları', 'Magnezyum, titanyum', 'Özel kuru toz (D tipi)'],
        ['E', 'Elektrik yangınları', 'Elektrikli cihaz, pano', 'CO₂, kuru kimyevi toz (SU ASLA!)'],
        ['F', 'Bitkisel/hayvansal yağ', 'Kızartma yağı, zeytinyağı', 'Özel F tipi söndürücü'],
      ],
    ],

    [
      'title' => 'Yangın Söndürücü Kullanımı — PASS Tekniği',
      'type'  => 'steps',
      'items' => [
        ['num'=>'P', 'title'=>'Pin — Kilidi Çek', 'text'=>'Söndürücünün emniyet pimini (mandalını) çek.'],
        ['num'=>'A', 'title'=>'Aim — Hedef Al', 'text'=>'Hortumu ateşin tabanına (köküne) yönelt. Aleve değil, zemine!'],
        ['num'=>'S', 'title'=>'Squeeze — Sıkıştır', 'text'=>'Kolu sıkıştırarak söndürücüyü devreye al.'],
        ['num'=>'S', 'title'=>'Sweep — Süpür', 'text'=>'Sağa-sola yay hareketi yaparak tüm alevi kapat.'],
      ],
    ],

    [
      'title' => 'Tahliye Prosedürü',
      'type'  => 'alert',
      'color' => 'warning',
      'content' => '
        <ol>
          <li>Yangın alarmını çal / 110 yangın, 112 acil hatlarını ara</li>
          <li>Soğukkanlılığını koru, paniği önle</li>
          <li>Tahliye planına göre <strong>merdivenden</strong> in (asansör KULLANMA)</li>
          <li>Duman varsa <strong>eğil veya emekle</strong> — duman tavanda yoğunlaşır</li>
          <li>Kapıdan çıkmadan önce kapı kolunu elle kontrol et (sıcaksa açma!)</li>
          <li>Toplanma noktasında say ve kontrol et</li>
          <li>Tahliye tamamlanmadan binaya geri girme</li>
        </ol>',
    ],

    [
      'title' => 'Duman Altında Hareket',
      'type'  => 'cards',
      'items' => [
        ['icon'=>'⬇️', 'title'=>'Eğil / Emekle', 'text'=>'Duman zehirli gazlar içerir ve üstte birikir. Yerde oksijen daha temizdir.'],
        ['icon'=>'👃', 'title'=>'Ağzını Kapat', 'text'=>'Islak bez, elbise veya avucunla ağız ve burnunu kapat.'],
        ['icon'=>'🚪', 'title'=>'Kapı Kontrolü', 'text'=>'Her kapıyı açmadan önce önce elle veya sırtınla kontrol et. Sıcaksa o yoldan gitme.'],
        ['icon'=>'🏠', 'title'=>'Mahsur Kalırsan', 'text'=>'Kapı aralıklarını tıka, pencereyi aç, el salla ve bağır. Kendiliğinden atlamaya çalışma.'],
      ],
    ],

    [
      'title' => 'Sprinkler ve Yangın Algılama Sistemleri',
      'type'  => 'table',
      'headers' => ['Sistem', 'Çalışma Prensibi', 'Dikkat'],
      'rows' => [
        ['Duman Dedektörü', 'Dumandaki partikülleri algılar', 'Pişirme dumanı yanlış alarm verebilir'],
        ['Isı Dedektörü', 'Sıcaklık eşiğini (57°C+) algılar', 'Daha yavaş tepki'],
        ['Sprinkler', 'Başlıktaki erime elemanı 68-74°C\'de açılır', 'Yangına yakın başlık açılır, hepsi değil'],
        ['Yangın Dolaşım Sistemi', 'İtfaiyenin bağlanacağı sistemi besler', 'Bağlantı ağızları serbest bırakılmalı'],
      ],
    ],

  ],
],

/* ══════════════════════════════════════════════════════════
   TRAFİK
══════════════════════════════════════════════════════════ */
'trafik' => [
  'title' => 'Trafik ve Çevre Bilgisi',
  'icon'  => '🚦',
  'color' => '#27ae60',
  'sections' => [

    [
      'title' => 'Hız Sınırları Tablosu',
      'type'  => 'table',
      'headers' => ['Yol Tipi', 'Otomobil', 'Minibüs/Kamyonet', 'Kamyon/Otobüs'],
      'rows' => [
        ['Şehir içi', '50 km/s', '50 km/s', '50 km/s'],
        ['Şehirlerarası', '90 km/s', '80 km/s', '80 km/s'],
        ['Bölünmüş yol', '110 km/s', '90 km/s', '90 km/s'],
        ['Otoyol', '120 km/s', '100 km/s', '90 km/s'],
        ['Okul önü (belirli saatler)', '30 km/s', '30 km/s', '30 km/s'],
      ],
    ],

    [
      'title' => 'Alkol Sınırları',
      'type'  => 'alert',
      'color' => 'danger',
      'content' => '
        <table style="width:100%;border-collapse:collapse;font-size:0.9rem">
          <tr style="border-bottom:1px solid rgba(255,255,255,0.2)">
            <th style="text-align:left;padding:0.5rem">Sürücü Tipi</th>
            <th style="text-align:left;padding:0.5rem">Limit</th>
            <th style="text-align:left;padding:0.5rem">Yaptırım</th>
          </tr>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.1)">
            <td style="padding:0.5rem">Özel araç sürücüsü</td>
            <td style="padding:0.5rem">0,50 promil</td>
            <td style="padding:0.5rem">Trafikten men + para cezası</td>
          </tr>
          <tr style="border-bottom:1px solid rgba(255,255,255,0.1)">
            <td style="padding:0.5rem">Ticari araç / servis</td>
            <td style="padding:0.5rem">0,21 promil</td>
            <td style="padding:0.5rem">Trafikten men + para cezası</td>
          </tr>
          <tr>
            <td style="padding:0.5rem">1,00 promilin üstü</td>
            <td style="padding:0.5rem">—</td>
            <td style="padding:0.5rem">Hapis cezası riski (TCK)</td>
          </tr>
        </table>',
    ],

    [
      'title' => 'Ceza Puanı Sistemi',
      'type'  => 'table',
      'headers' => ['İhlal', 'Para Cezası', 'Ceza Puanı'],
      'rows' => [
        ['Kırmızı ışık ihlali', 'Yüksek', '15 puan'],
        ['Hız sınırı aşımı (%10-30)', 'Orta', '5 puan'],
        ['Hız sınırı aşımı (%30-50)', 'Yüksek', '10 puan'],
        ['Hız sınırı aşımı (%50+)', 'Çok yüksek', '15 puan + men'],
        ['Emniyet kemeri takmama', 'Düşük', '5 puan'],
        ['Cep telefonu', 'Orta', '5 puan'],
        ['Sürücü belgesi yanında bulundurmama', 'Düşük', 'Uyarı'],
        ['Yaya önceliği ihlali', 'Orta', '10 puan'],
      ],
    ],

    [
      'title' => 'Kavşaklarda Öncelik Sırası',
      'type'  => 'steps',
      'items' => [
        ['num'=>'1', 'title'=>'Dur/Yield İşareti', 'text'=>'DUR işareti olan araç, diğer tüm araçları geçirir.'],
        ['num'=>'2', 'title'=>'Anayol', 'text'=>'Tali yoldan gelen araç, anayoldan gelen araca yol verir.'],
        ['num'=>'3', 'title'=>'Sağdan Gelen', 'text'=>'İşaretsiz kavşakta sağdan gelen araç önceliklidir.'],
        ['num'=>'4', 'title'=>'Kavşağa Önce Giren', 'text'=>'Kavşağa daha önce girmiş araç önceliklidir.'],
        ['num'=>'5', 'title'=>'Her Zaman Öncelikli', 'text'=>'Ambulans, itfaiye, polis — siren çalarken her zaman önceliklidir.'],
      ],
    ],

    [
      'title' => 'Trafik Kazasında Yapılacaklar',
      'type'  => 'steps',
      'items' => [
        ['num'=>'1', 'title'=>'Güvenliği Sağla', 'text'=>'Aracı güvenli yere çek, dörtlü flaşörü aç, reflektör koy.'],
        ['num'=>'2', 'title'=>'112\'yi Ara', 'text'=>'Yaralı varsa hemen ambulans ve polisi çağır.'],
        ['num'=>'3', 'title'=>'İlk Yardım', 'text'=>'Yaralılara ilk yardım uygula. Bilincini kaybetmiş kişiyi hareket ettirme!'],
        ['num'=>'4', 'title'=>'Tutanak', 'text'=>'Karşı sürücü ile kaza tutanağı doldur. Tanık bilgilerini al.'],
        ['num'=>'5', 'title'=>'Kaçma', 'text'=>'Kaza yerinden KAÇMAK suçtur. Hapis cezasına yol açar.'],
      ],
    ],

    [
      'title' => 'Güvenli Sürüş İlkeleri',
      'type'  => 'cards',
      'items' => [
        ['icon'=>'📏', 'title'=>'3 Saniyelik Kural', 'text'=>'Önümdeki araç bir noktayı geçtikten sonra ben o noktaya en az 3 saniyede ulaşmalıyım.'],
        ['icon'=>'👁️', 'title'=>'Kör Nokta', 'text'=>'Şerit değiştirmeden önce sol omzundan arkaya bak. Aynalar kör noktayı göstermez.'],
        ['icon'=>'🌧️', 'title'=>'Yağmur', 'text'=>'Islak yolda hızı %30 düşür. Farları yak. Ani frenden kaçın.'],
        ['icon'=>'🌙', 'title'=>'Gece', 'text'=>'Uzun farları karşıdan araç gelince kıs. Gece görüş mesafesi kısalır, hızı düşür.'],
      ],
    ],

  ],
],

/* ══════════════════════════════════════════════════════════
   SİLAH
══════════════════════════════════════════════════════════ */
'silah' => [
  'title' => 'Silah Bilgisi',
  'icon'  => '🔫',
  'color' => '#95a5a6',
  'sections' => [

    [
      'title' => 'Ateşli Silahların Sınıflandırması',
      'type'  => 'table',
      'headers' => ['Tür', 'Özellik', 'Örnek'],
      'rows' => [
        ['Tabanca', 'Tek elle kullanılır, taşınabilir', 'Glock 17, Yavuz 16'],
        ['Av tüfeği (pompalı)', 'Çok amaçlı, saçma veya tek kurşun', 'Mossberg, Remington'],
        ['Yarı otomatik tüfek', 'Her tetik çekişte bir mermi', 'Kalaşnikof türevleri'],
        ['Tam otomatik', 'Tetik basılı tutulunca sürekli ateş — özel izin gerekir', 'MP5, G3'],
      ],
    ],

    [
      'title' => 'Silahın Temel Parçaları (Tabanca)',
      'type'  => 'accordion',
      'items' => [
        ['title'=>'Namlu', 'text'=>'Merminin içinden geçerek yönlendirildiği metal boru. İçindeki yivler mermiye dönme hareketi verir ve isabeти artırır.'],
        ['title'=>'Sürgü (Slide)', 'text'=>'Tabancalarda üstte hareket eden parça. Geriye çekilince fişek yatağı açılır ve boş kovan atılır, ileri gelince yeni mermi sürülür.'],
        ['title'=>'Tetik Mekanizması', 'text'=>'Tetik çekilince vurucu iğneyi (ateşleme iğnesi) harekete geçirir. İğne kapsüle çarparak ateşlemeyi başlatır.'],
        ['title'=>'Şarjör / Magazin', 'text'=>'Mermileri tutan ve sırayla besleme yapan parça. Tabancalarda çıkartılabilir şarjörler kullanılır.'],
        ['title'=>'Emniyet (Safety)', 'text'=>'Kazara ateşlenmeyi önleyen mekanizma. Tam emniyet, yarı emniyet, emniyetsiz pozisyonlar olabilir. Göreve giderken emniyet kontrol edilmeli.'],
        ['title'=>'Sürgü Durdurucusu', 'text'=>'Son mermi atıldıktan sonra sürgüyü açık pozisyonda tutan parça. Şarjörün bittiğini gösterir.'],
      ],
    ],

    [
      'title' => 'Silah Güvenliği — Dört Altın Kural',
      'type'  => 'alert',
      'color' => 'danger',
      'content' => '
        <ol>
          <li><strong>Her silahı yüklü gibi davran.</strong> "Boş" dediğin silahla bile güvenlik ihmal edilmez.</li>
          <li><strong>Hedefinden emin olmadan parmağını tetiğe koyma.</strong> Tetik muhafazasının dışında tut.</li>
          <li><strong>Silahı asla vurmak istemediğin şeye doğrultma.</strong></li>
          <li><strong>Hedefinin arkasını bil.</strong> Mermi geçebilir veya sıçrayabilir.</li>
        </ol>',
    ],

    [
      'title' => 'Silah Temizliği',
      'type'  => 'steps',
      'items' => [
        ['num'=>'1', 'title'=>'Boşalt', 'text'=>'Şarjörü çıkar. Sürgüyü geri çekerek namludaki merminin olmadığını kontrol et.'],
        ['num'=>'2', 'title'=>'Parçalara Ayır', 'text'=>'Üretici kılavuzuna göre temel parçalara ayır (sürgü, namlu, yay, çerçeve).'],
        ['num'=>'3', 'title'=>'Namluyu Temizle', 'text'=>'Fırça ile içini fırçala. Bez geçirerek pisliği çıkar.'],
        ['num'=>'4', 'title'=>'Diğer Parçalar', 'text'=>'Ateşleme mekanizması, ray yüzeyleri, yay temizlenir.'],
        ['num'=>'5', 'title'=>'Yağla', 'text'=>'Hareketli yüzeylere ince tabaka silah yağı sür. Fazla yağ kötüdür.'],
        ['num'=>'6', 'title'=>'Monte Et', 'text'=>'Parçaları ters sırayla birleştir, sürgü hareketi ve emniyeti test et.'],
      ],
    ],

    [
      'title' => 'Yasal Silah Taşıma Kuralları',
      'type'  => 'table',
      'headers' => ['Durum', 'Kural'],
      'rows' => [
        ['Görev sırasında', 'Silah kılıfta, şarjörlü, emniyette taşınır'],
        ['Görev alanı dışında', 'Ayrı silah taşıma ruhsatı gerekir (5 yıllık)'],
        ['Devir teslim', 'Silah sayılarak, kontrol edilerek tutanakla teslim edilir'],
        ['Kayıp/çalıntı', 'Derhal polise ve işverene bildirim zorunludur'],
        ['Arıza', 'Sadece yetkili silah tamircisine götürülür'],
        ['Saklama', 'Kilitli, erişilmez ve ateşli silah kasasında saklanır'],
      ],
    ],

    [
      'title' => 'Ateş Açma Kademesi',
      'type'  => 'steps',
      'items' => [
        ['num'=>'1', 'title'=>'Uyar (Söz)', 'text'=>'"Dur! Polis! Özel güvenlik!" — sesli uyarı yap.'],
        ['num'=>'2', 'title'=>'Uyar (Görsel)', 'text'=>'Silahı göster, tehdit gerçekliğini anla.'],
        ['num'=>'3', 'title'=>'Uyarı Atışı', 'text'=>'Kaçmayı engellemek için (yakalamada) — yasal mevzuata göre.'],
        ['num'=>'4', 'title'=>'Etkisiz Kılma Atışı', 'text'=>'Son çare — meşru müdafaa koşullarında, orantılı biçimde.'],
      ],
    ],

  ],
],

/* ══════════════════════════════════════════════════════════
   KORUMA
══════════════════════════════════════════════════════════ */
'koruma' => [
  'title' => 'Koruma ve Güvenlik',
  'icon'  => '🛡️',
  'color' => '#2c3e50',
  'sections' => [

    [
      'title' => 'Giriş Kontrol Sistemleri',
      'type'  => 'cards',
      'items' => [
        ['icon'=>'🏷️', 'title'=>'Kimlik Doğrulama', 'text'=>'Kimlik kartı, personel kartı, biyometrik (parmak izi, yüz tanıma) sistemler.'],
        ['icon'=>'🔄', 'title'=>'Turnike', 'text'=>'Yüksek trafikli giriş noktalarında (metro, stadyum). Kişi başı geçiş sağlar.'],
        ['icon'=>'🔍', 'title'=>'El Dedektörü & X-ray', 'text'=>'Metal tespiti ve eşya taraması. Personel eğitimi şarttır.'],
        ['icon'=>'📋', 'title'=>'Ziyaretçi Kaydı', 'text'=>'Gelen her ziyaretçi kayıt altına alınır. Refakatçi atanır.'],
        ['icon'=>'🚗', 'title'=>'Araç Arama', 'text'=>'Şüpheli araçlar alttan ayna ile kontrol edilir. Şüpheli durumda kolluk çağrılır.'],
        ['icon'=>'🪟', 'title'=>'Tailgating Önleme', 'text'=>'Yetkili kişinin peşinden izinsiz giriş. Personel eğitimi ve turnike ile önlenir.'],
      ],
    ],

    [
      'title' => 'Devriye (Patrol) Teknikleri',
      'type'  => 'accordion',
      'items' => [
        ['title'=>'Düzenli Devriye', 'text'=>'Belirli güzergah ve zamanlarda yapılır. Öngörülebilir olduğu için güvenlik açığı oluşturabilir. Takvim karıştırılmalıdır.'],
        ['title'=>'Rastgele Devriye', 'text'=>'Önceden belirlenmeyen zaman ve güzergahlarda. Olası tehditlere karşı daha etkili.'],
        ['title'=>'Devriye Notu', 'text'=>'Her devriyede gözlemlenen anormallikler not alınır. Saati, konumu ve durumu yaz.'],
        ['title'=>'Kör Noktalar', 'text'=>'Kamera veya gözün ulaşamadığı noktalar. Düzenli fiziksel devriyeyle desteklenmelidir.'],
        ['title'=>'Gece Devriyesi', 'text'=>'Işık kontrollü kullanılır. Gözlerinizi karanlığa alıştırın. Mümkün olduğunca gizli kal.'],
      ],
    ],

    [
      'title' => 'VIP (Önemli Kişi) Koruma Esasları',
      'type'  => 'steps',
      'items' => [
        ['num'=>'1', 'title'=>'Güvenlik Halkası', 'text'=>'İç çember (yakın koruma) + dış çember (uzak çevre güvenliği). Her katmanın rolü ayrıdır.'],
        ['num'=>'2', 'title'=>'Güzergah Keşfi', 'text'=>'Ana ve alternatif güzergahlar önceden keşfedilir. Tehlike noktaları belirlenir.'],
        ['num'=>'3', 'title'=>'Araç Güvenliği', 'text'=>'Koruma aracı önceden kontrol edilir (altı, bagajı). Konvoy düzeni korunur.'],
        ['num'=>'4', 'title'=>'Kalabalık Kontrolü', 'text'=>'VIP ile kalabalık arasında mesafe korunur. Şüpheli hareketler izlenir.'],
        ['num'=>'5', 'title'=>'İletişim', 'text'=>'Tüm ekip telsizle bağlantıda. Kod kelimeler önceden belirlenir.'],
        ['num'=>'6', 'title'=>'Olay Anı', 'text'=>'Tehdide karşı VIP hemen güvenli alana çekilir. Koruma kalkanı oluşturulur.'],
      ],
    ],

    [
      'title' => 'Bomba Tehdidi Prosedürü',
      'type'  => 'alert',
      'color' => 'danger',
      'content' => '
        <ol>
          <li>Tehditkâr aramada <strong>sakin kal</strong>, konuşmaya devam et ve bilgi topla (ses tonu, arka plan sesi, kullanılan kelimeler).</li>
          <li>Aramayı kapatmadan önce başka birini <strong>polisi arama</strong> için uyar (155).</li>
          <li>Şüpheli paket görürsen: <strong>dokunma, taşıma, suyla ıslatma.</strong></li>
          <li>Çevreyi en az <strong>100 metre</strong> tahliye et.</li>
          <li>Tüm tahliye sonrası polisi ve imha ekibini bekle.</li>
          <li>Bina yönetimini ve acil servisleri bilgilendir.</li>
        </ol>',
    ],

    [
      'title' => 'CCTV ve Güvenlik Kamerası Sistemleri',
      'type'  => 'table',
      'headers' => ['Kamera Tipi', 'Özellik', 'Kullanım Yeri'],
      'rows' => [
        ['Sabit Kamera', 'Belirli bir noktayı sürekli izler', 'Giriş kapıları, kasalar'],
        ['PTZ (Pan-Tilt-Zoom)', 'Uzaktan döner, eğilir, yakınlaşır', 'Geniş alanlar, otopark'],
        ['Gizli Kamera', 'Görünmez, caydırıcı değil ama kayıt yapar', 'İç tehdit takibi'],
        ['Termal Kamera', 'Karanlıkta ısı farkıyla tespit eder', 'Çevre güvenliği, gece'],
        ['IP Kamera', 'Ağ üzerinden izleme, uzaktan erişim', 'Modern sistemler'],
      ],
    ],

    [
      'title' => 'Güvenlik Raporu ve Kayıt Tutma',
      'type'  => 'text',
      'content' => '
        <p>Her güvenlik görevlisi şu kayıtları tutmakla yükümlüdür:</p>
        <ul>
          <li><strong>Vardiya Defteri:</strong> Başlangıç-bitiş saati, gözlemler, özel durumlar</li>
          <li><strong>Olay Raporu:</strong> Kim, ne, nerede, ne zaman, nasıl — 5N1K formatında</li>
          <li><strong>Ziyaretçi Kayıt Defteri:</strong> Giriş-çıkış saatleri, kimlik bilgisi, ziyaret amacı</li>
          <li><strong>Teslim-Tesellüm Tutanağı:</strong> Vardiya devri; anahtar, silah, önemli bilgiler</li>
        </ul>
        <p>⚠️ Kayıtlar hukuki delil niteliği taşıdığından <strong>eksiksiz ve okunabilir</strong> tutulmalıdır.</p>',
    ],

  ],
],

/* ══════════════════════════════════════════════════════════
   İLETİŞİM
══════════════════════════════════════════════════════════ */
'iletisim' => [
  'title' => 'İletişim ve Alarm Sistemleri',
  'icon'  => '📡',
  'color' => '#8e44ad',
  'sections' => [

    [
      'title' => 'Telsiz Haberleşme Terimleri',
      'type'  => 'table',
      'headers' => ['Terim', 'Anlamı'],
      'rows' => [
        ['Over', 'Konuşmam bitti, seni bekliyorum (cevap ver)'],
        ['Out / Bitti', 'Görüşme sona erdi, kanal kapatılıyor'],
        ['Roger / Anlaşıldı', 'Mesajı aldım ve anladım'],
        ['Wilco', 'Anladım ve yapacağım (Will comply)'],
        ['Negatif', 'Hayır / Olumsuz'],
        ['Afirmatif', 'Evet / Olumlu'],
        ['Mayday', 'Hayati tehlike, acil yardım'],
        ['Tekrar / Say Again', 'Mesajı tekrar et, anlamadım'],
        ['Bekle / Stand By', 'Bekle, hemen döneceğim'],
        ['Kopyaladım', 'Mesajı eksiksiz aldım'],
      ],
    ],

    [
      'title' => 'Telsizle Doğru Konuşma Tekniği',
      'type'  => 'steps',
      'items' => [
        ['num'=>'1', 'title'=>'Dinle', 'text'=>'Konuşmadan önce kanalın boş olduğundan emin ol.'],
        ['num'=>'2', 'title'=>'Bas & Bekle', 'text'=>'PTT (push to talk) düğmesine bas, 1-2 saniye bekle, sonra konuş.'],
        ['num'=>'3', 'title'=>'Kim → Kime', 'text'=>'"Merkez, 1 numara arayor" formatını kullan.'],
        ['num'=>'4', 'title'=>'Kısa & Net', 'text'=>'Gereksiz kelimeler kullanma. Kısa cümleler, net bilgi.'],
        ['num'=>'5', 'title'=>'Over De', 'text'=>'Konuşma bitince "over" veya "bitti" de.'],
      ],
    ],

    [
      'title' => 'Alarm Sistemi Türleri',
      'type'  => 'accordion',
      'items' => [
        ['title'=>'Hareket Dedektörü (PIR)', 'text'=>'Kızılötesi enerji değişikliğini algılar. İnsan veya hayvan hareketine tepki verir. Yanlış alarm oranı düşütülmek için çift teknoloji kullanılır.'],
        ['title'=>'Manyetik Kapı/Pencere Sensörü', 'text'=>'Kapı veya pencere açıldığında mıknatıs bağlantısı kesilir ve alarm tetiklenir. En yaygın kullanılan sensör türü.'],
        ['title'=>'Cam Kırılma Sensörü', 'text'=>'Cam kırılmasının ses frekansını algılar. Pencere kenarına monte edilir.'],
        ['title'=>'Panik Butonu', 'text'=>'Personelin gizlice alarm vermesi için. Masanın altına, kasa bölgesine yerleştirilir. Tetiklenince merkez ve polis uyarılır.'],
        ['title'=>'Bariyer / Işın Dedektörü', 'text'=>'İki nokta arasında kızılötesi ışın yayar. Işın kesilince alarm çalışır. Çevre güvenliğinde kullanılır.'],
        ['title'=>'Alarm İzleme Merkezi', 'text'=>'Alarm sinyali güvenlik merkezi veya özel izleme firmasına iletilir. 7/24 izleme yapılır.'],
      ],
    ],

    [
      'title' => 'Alarm Yorgunluğu (Alarm Fatigue)',
      'type'  => 'alert',
      'color' => 'warning',
      'content' => '
        <p><strong>Alarm Yorgunluğu:</strong> Çok sık yanlış alarm nedeniyle personelin gerçek alarmlara duyarsızlaşmasıdır.</p>
        <ul>
          <li>Yanlış alarmlar sisteme duyulan güveni zedeler.</li>
          <li>Gerçek tehdit anında tepki gecikmesine yol açar.</li>
          <li><strong>Çözüm:</strong> Sensör kalibrasyonu, çift doğrulama sistemi, düzenli bakım.</li>
          <li>Her alarm — yanlış da olsa — protokol gereği değerlendirilmeli ve kayıt altına alınmalıdır.</li>
        </ul>',
    ],

    [
      'title' => 'Acil İletişim Numaraları',
      'type'  => 'table',
      'headers' => ['Hizmet', 'Numara'],
      'rows' => [
        ['Genel Acil', '112'],
        ['Polis İmdat', '155'],
        ['Jandarma', '156'],
        ['İtfaiye', '110'],
        ['Sahil Güvenlik', '158'],
        ['Doğalgaz Acil', '187'],
        ['ALO Şiddet Hattı', '183'],
      ],
    ],

  ],
],

/* ══════════════════════════════════════════════════════════
   PSİKOLOJİ
══════════════════════════════════════════════════════════ */
'psikoloji' => [
  'title' => 'Davranış Bilimleri',
  'icon'  => '🧠',
  'color' => '#16a085',
  'sections' => [

    [
      'title' => 'Kalabalık Psikolojisi ve Kontrolü',
      'type'  => 'text',
      'content' => '
        <p>Kalabalıklar bireysel davranıştan farklı bir psikolojiye sahiptir. Güvenlik personeli bunu anlamalıdır.</p>
        <ul>
          <li><strong>Kalabalık Aklı:</strong> Bireyler grupta farklı karar alır. Panik bulaşıcıdır.</li>
          <li><strong>Yönlendirme:</strong> Net, kısa ve sakin komutlar. "Sola gidin!" değil "Buraya gelmeyin!" — negatif komutlar panik artırır.</li>
          <li><strong>Güven:</strong> Üniformanız güven verir. Sakin duruş, kalabalığı sakinleştirir.</li>
          <li><strong>Flaş Noktası:</strong> Kalabalığın paniğe geçeceği an. Önceden tespit edilmeli, önlem alınmalı.</li>
        </ul>',
    ],

    [
      'title' => 'Kriz İletişimi Teknikleri',
      'type'  => 'accordion',
      'items' => [
        ['title'=>'Aktif Dinleme', 'text'=>'Karşınızdaki konuşurken gerçekten dinleyin. Söz kesmeyin. Göz teması kurun. "Sizi duyuyorum" deyin.'],
        ['title'=>'Empati Kurma', 'text'=>'Karşınızdakinin duygularını yargılamadan anlayın: "Bu durumda sinirlenmenizi anlıyorum."'],
        ['title'=>'Sakin Ton', 'text'=>'Sesinizi yükseltmeyin. Alçak, sakin ses tonu kişiyi yavaşlatır. Agresif ton agresyonu artırır.'],
        ['title'=>'Seçenek Sunma', 'text'=>'"Bunu yapmazsan..." yerine "İki seçeneğin var..." — kişiye kontrol hissi verir, direnci azaltır.'],
        ['title'=>'Taktik Empati', 'text'=>'FBI müzakere tekniği. Karşı tarafın duygularını yüksek sesle ifade edin: "Köşeye sıkışmış hissediyorsun..." Bu, güven oluşturur.'],
      ],
    ],

    [
      'title' => 'Stres ve Performans',
      'type'  => 'cards',
      'items' => [
        ['icon'=>'📈', 'title'=>'Optimal Stres', 'text'=>'Az stres performansı artırır (Yerkes-Dodson yasası). Sıfır stres = düşük dikkat. Çok yüksek stres = kötü karar.'],
        ['icon'=>'🫁', 'title'=>'Nefes Tekniği', 'text'=>'4 saniye nefes al, 4 bekle, 4 ver. Kalp ritmi yavaşlar, zihin sakinleşir. Baskı altında kullan.'],
        ['icon'=>'😡', 'title'=>'Öfke Yönetimi', 'text'=>'Provokasyona karşı tepki verme. "Tepki değil, yanıt" ver. 10 saniye bekle, sonra konuş.'],
        ['icon'=>'🛌', 'title'=>'Vardiya Yorgunluğu', 'text'=>'Gece vardiyası dikkat düşürür. Her 2 saatte bir kısa mola. Uyku borcunu haftaiçi öde.'],
      ],
    ],

    [
      'title' => 'Özel Durumlar',
      'type'  => 'table',
      'headers' => ['Durum', 'Belirti', 'Yaklaşım'],
      'rows' => [
        ['Alkol/Uyuşturucu', 'Dengesiz yürüyüş, uyumsuz davranış', 'Sakin tut, kolluk çağır, yalnız bırakma'],
        ['Akıl Sağlığı Krizi', 'Anlamsız konuşma, panik atak', 'Yargılama, bağırma; sakin kal, 112 ara'],
        ['İntihar Tehdidi', 'Veda mesajları, kendine zarar', 'Yalnız bırakma, 182 intihar önleme hattı'],
        ['Stokholm Sendromu', 'Rehine faillere sempati', 'Müzakereci bilinmeli; tahliyede rehineye dikkat'],
        ['Agresif Kişi', 'Bağırma, tehdit', 'Mesafe koy, onu duyduğunu belli et, ekip çağır'],
      ],
    ],

    [
      'title' => 'Beden Dili ve İletişim',
      'type'  => 'text',
      'content' => '
        <p>İletişimin <strong>%55\'i beden dili</strong>, %38\'i ses tonu, yalnızca %7\'si kelimelerdir.</p>
        <ul>
          <li><strong>Duruş:</strong> Dik, kararlı ama agresif değil. Kolları kavuşturma — kapalı mesaj verir.</li>
          <li><strong>Göz Teması:</strong> Sabit ama rahatsız edici olmayan. Ne kaçın ne de saldırgan bak.</li>
          <li><strong>Mesafe:</strong> Kişisel alan ~60 cm. Bu mesafenin altına inme, üst arama hariç.</li>
          <li><strong>Açık El:</strong> Tehdit göstermediğinizi belli eder. Avuç dışarı = teslim değil, sakin olma işareti.</li>
        </ul>',
    ],

  ],
],

]; // end return
