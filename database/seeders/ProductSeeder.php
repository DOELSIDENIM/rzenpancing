<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // KATEGORI 1: JORAN TEGEK
        // ==========================================
        
        $tegek1 = Product::create([
            'category_id' => 1,
            'name' => 'Tegek 1 - Carbon Hybrid',
            'slug' => 'tegek-1-carbon-hybrid',
            'description' => 'Ringan, bahan carbon hybrid – cocok pemula. Material berkualitas dengan harga terjangkau. Cocok untuk memancing di sungai dan danau. Panjang 3.6 meter dengan daya lentur yang baik.',
            'price' => 350000,
            'stock' => 15,
            'sku' => 'TGK-001',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $tegek1->id,
            'image_path' => 'products/tegek1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $tegek2 = Product::create([
            'category_id' => 1,
            'name' => 'Tegek 2 - Telanjang Series',
            'slug' => 'tegek-2-telanjang-series',
            'description' => 'Desain telanjang, keseimbangan terbaik. Cocok untuk pemancing menengah. Material premium dengan finishing glossy. Panjang 4.5 meter untuk jangkauan maksimal.',
            'price' => 450000,
            'stock' => 12,
            'sku' => 'TGK-002',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $tegek2->id,
            'image_path' => 'products/tegek2.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $tegek3 = Product::create([
            'category_id' => 1,
            'name' => 'Tegek 3 - Premium Carbon',
            'slug' => 'tegek-3-premium-carbon',
            'description' => 'Premium carbon – ringan & cepat. Untuk pemancing profesional yang menginginkan performa maksimal. 100% carbon fiber dengan teknologi Jepang. Bobot ultra ringan hanya 180 gram.',
            'price' => 750000,
            'stock' => 8,
            'sku' => 'TGK-003',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $tegek3->id,
            'image_path' => 'products/tegek3.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        ProductImage::create([
            'product_id' => $tegek3->id,
            'image_path' => 'products/tegek3-2.jpg',
            'is_primary' => false,
            'order' => 2
        ]);

        $tegek4 = Product::create([
            'category_id' => 1,
            'name' => 'Tegek 4 - Anti Boncoss',
            'slug' => 'tegek-4-anti-boncoss',
            'description' => 'Pancing yang enak dipakai, ANTI BONCOSS. Kokoh dan tahan lama untuk pemakaian intensif. Material fiber glass reinforced yang sangat kuat. Garansi 1 tahun.',
            'price' => 550000,
            'stock' => 10,
            'sku' => 'TGK-004',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $tegek4->id,
            'image_path' => 'products/tegek4.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $orcaTJL = Product::create([
            'category_id' => 1,
            'name' => 'Orca TJL Special Edition',
            'slug' => 'orca-tjl-special-edition',
            'description' => 'Joran tegek spesial edition dari seri Orca. Kombinasi teknologi dan kenyamanan. Limited edition dengan desain eksklusif. Dilengkapi dengan grip karet premium.',
            'price' => 650000,
            'stock' => 6,
            'sku' => 'TGK-005',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $orcaTJL->id,
            'image_path' => 'products/orca-tjl.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $tegek5 = Product::create([
            'category_id' => 1,
            'name' => 'Tegek 5 - Competition Pro',
            'slug' => 'tegek-5-competition-pro',
            'description' => 'Joran untuk kompetisi dengan sensitivitas tinggi. Digunakan oleh pemancing profesional dalam turnamen. Carbon nano technology untuk respons cepat.',
            'price' => 950000,
            'stock' => 5,
            'sku' => 'TGK-006',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $tegek5->id,
            'image_path' => 'products/tegek5.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $tegek6 = Product::create([
            'category_id' => 1,
            'name' => 'Tegek 6 - Budget Friendly',
            'slug' => 'tegek-6-budget-friendly',
            'description' => 'Joran ekonomis untuk pemula. Kualitas bagus dengan harga terjangkau. Cocok untuk belajar memancing. Panjang 3 meter, mudah dibawa.',
            'price' => 250000,
            'stock' => 25,
            'sku' => 'TGK-007',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $tegek6->id,
            'image_path' => 'products/tegek6.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        // ==========================================
        // KATEGORI 2: REEL PANCING
        // ==========================================
        
        $reel1 = Product::create([
            'category_id' => 2,
            'name' => 'Reel Spinning Pro 5000',
            'slug' => 'reel-spinning-pro-5000',
            'description' => 'Reel spinning, 5+1 bearing. Smooth drag system untuk performa optimal. Kapasitas line 200m. Ratio gear 5.2:1. Cocok untuk berbagai jenis ikan.',
            'price' => 280000,
            'stock' => 20,
            'sku' => 'REEL-001',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $reel1->id,
            'image_path' => 'products/reel1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        ProductImage::create([
            'product_id' => $reel1->id,
            'image_path' => 'products/reel1-2.jpg',
            'is_primary' => false,
            'order' => 2
        ]);

        $reel2 = Product::create([
            'category_id' => 2,
            'name' => 'Reel Saltwater Master',
            'slug' => 'reel-saltwater-master',
            'description' => 'Reel untuk air laut, tahan korosi. Anti karat dengan material premium. 7+1 bearing system. Sealed drag untuk perlindungan maksimal dari air asin.',
            'price' => 450000,
            'stock' => 15,
            'sku' => 'REEL-002',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $reel2->id,
            'image_path' => 'products/reel2.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $reel3 = Product::create([
            'category_id' => 2,
            'name' => 'Reel Baitcasting Elite',
            'slug' => 'reel-baitcasting-elite',
            'description' => 'Reel baitcasting untuk pemancing advanced. Kontrol presisi dengan magnetic brake system. 10+1 bearing ultra smooth. Cocok untuk teknik casting jarak jauh.',
            'price' => 650000,
            'stock' => 10,
            'sku' => 'REEL-003',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $reel3->id,
            'image_path' => 'products/reel3.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $reel4 = Product::create([
            'category_id' => 2,
            'name' => 'Reel Ultralight 2000',
            'slug' => 'reel-ultralight-2000',
            'description' => 'Reel ringan untuk joran ultralight. Bobot hanya 200 gram. Perfect balance untuk sensitivitas maksimal. Cocok untuk ikan kecil hingga menengah.',
            'price' => 320000,
            'stock' => 18,
            'sku' => 'REEL-004',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $reel4->id,
            'image_path' => 'products/reel4.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $reel5 = Product::create([
            'category_id' => 2,
            'name' => 'Reel Heavy Duty 8000',
            'slug' => 'reel-heavy-duty-8000',
            'description' => 'Reel heavy duty untuk ikan besar. Maximum drag 15kg. Body aluminium super kuat. Dilengkapi double handle untuk power maksimal.',
            'price' => 850000,
            'stock' => 7,
            'sku' => 'REEL-005',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $reel5->id,
            'image_path' => 'products/reel5.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        // ==========================================
        // KATEGORI 3: UMPAN & AKSESORIS
        // ==========================================
        
        $umpan1 = Product::create([
            'category_id' => 3,
            'name' => 'Umpan Premium Fresh',
            'slug' => 'umpan-premium-fresh',
            'description' => 'Umpan segar, aroma kuat. Dijamin menarik perhatian ikan dengan cepat. Terbuat dari bahan alami. Cocok untuk ikan air tawar. Kemasan 500 gram.',
            'price' => 50000,
            'stock' => 50,
            'sku' => 'UMP-001',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $umpan1->id,
            'image_path' => 'products/umpan1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $umpan2 = Product::create([
            'category_id' => 3,
            'name' => 'Umpan Sintetis Durable',
            'slug' => 'umpan-sintetis-durable',
            'description' => 'Umpan sintetis, tahan lama. Bisa digunakan berulang kali. Tidak perlu penyimpanan khusus. Berbagai warna dan bentuk. Set isi 10 pieces.',
            'price' => 35000,
            'stock' => 60,
            'sku' => 'UMP-002',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $umpan2->id,
            'image_path' => 'products/umpan2.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $senar1 = Product::create([
            'category_id' => 3,
            'name' => 'Senar Monofilament 0.30mm',
            'slug' => 'senar-monofilament-030mm',
            'description' => 'Senar monofilament berkualitas tinggi. Kuat dan elastis. Breaking strength 8kg. Panjang 100 meter. Cocok untuk berbagai kondisi memancing.',
            'price' => 45000,
            'stock' => 40,
            'sku' => 'SEN-001',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $senar1->id,
            'image_path' => 'products/senar1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $senar2 = Product::create([
            'category_id' => 3,
            'name' => 'Senar PE Braided 4X',
            'slug' => 'senar-pe-braided-4x',
            'description' => 'Senar PE 4 strand braided. Super kuat dan tipis. Breaking strength 12kg dengan diameter 0.18mm. Zero stretch untuk sensitivitas maksimal. Panjang 150 meter.',
            'price' => 85000,
            'stock' => 30,
            'sku' => 'SEN-002',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $senar2->id,
            'image_path' => 'products/senar2.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $kail1 = Product::create([
            'category_id' => 3,
            'name' => 'Kail Ikan Assorted Set',
            'slug' => 'kail-ikan-assorted-set',
            'description' => 'Set kail berbagai ukuran. Isi 50 pieces berbagai size. Tajam dan anti karat. Material stainless steel. Cocok untuk pemancing yang butuh variasi.',
            'price' => 25000,
            'stock' => 70,
            'sku' => 'KAIL-001',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $kail1->id,
            'image_path' => 'products/kail1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $pelampung1 = Product::create([
            'category_id' => 3,
            'name' => 'Pelampung Waggler Float',
            'slug' => 'pelampung-waggler-float',
            'description' => 'Pelampung waggler untuk memancing jarak jauh. Sensitivitas tinggi. Berbagai ukuran gram. Set isi 5 pieces. Warna cerah untuk visibilitas baik.',
            'price' => 30000,
            'stock' => 45,
            'sku' => 'LAMP-001',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $pelampung1->id,
            'image_path' => 'products/pelampung1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $tackle1 = Product::create([
            'category_id' => 3,
            'name' => 'Tackle Box Organizer Pro',
            'slug' => 'tackle-box-organizer-pro',
            'description' => 'Box penyimpanan perlengkapan pancing. Multi compartment dengan sekat adjustable. Material plastik kuat dan waterproof. Ukuran 30x20x15cm. Handle nyaman untuk dibawa.',
            'price' => 120000,
            'stock' => 25,
            'sku' => 'BOX-001',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $tackle1->id,
            'image_path' => 'products/tacklebox1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $swivel1 = Product::create([
            'category_id' => 3,
            'name' => 'Swivel & Snap Connector Set',
            'slug' => 'swivel-snap-connector-set',
            'description' => 'Set swivel dan snap connector. Mencegah line twist. Smooth rotation. Isi 20 pieces berbagai size. Material brass berkualitas tinggi.',
            'price' => 20000,
            'stock' => 55,
            'sku' => 'SWIV-001',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $swivel1->id,
            'image_path' => 'products/swivel1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        $lure1 = Product::create([
            'category_id' => 3,
            'name' => 'Lure Minnow 10cm Predator',
            'slug' => 'lure-minnow-10cm-predator',
            'description' => 'Lure ikan predator model minnow. Panjang 10cm dengan aksi swimming realistis. Dilengkapi treble hook sharp. Berbagai warna menarik. Cocok untuk bass dan ikan predator lainnya.',
            'price' => 65000,
            'stock' => 35,
            'sku' => 'LURE-001',
            'is_featured' => true,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $lure1->id,
            'image_path' => 'products/lure1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        ProductImage::create([
            'product_id' => $lure1->id,
            'image_path' => 'products/lure1-2.jpg',
            'is_primary' => false,
            'order' => 2
        ]);

        $rod_holder = Product::create([
            'category_id' => 3,
            'name' => 'Rod Holder Portable',
            'slug' => 'rod-holder-portable',
            'description' => 'Tempat joran portable untuk memancing dari pinggir. Material aluminium ringan namun kuat. Adjustable angle. Mudah dipasang di tanah atau pasir. Tinggi 1.2 meter.',
            'price' => 95000,
            'stock' => 20,
            'sku' => 'HOLD-001',
            'is_featured' => false,
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $rod_holder->id,
            'image_path' => 'products/rodholder1.jpg',
            'is_primary' => true,
            'order' => 1
        ]);

        echo "✅ Berhasil membuat " . Product::count() . " produk\n";
        echo "✅ Berhasil membuat " . ProductImage::count() . " gambar produk\n";
    }
}