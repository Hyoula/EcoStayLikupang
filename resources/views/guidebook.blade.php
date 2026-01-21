@extends('layout.template')

@section('judul','Panduan Homestay')
{{-- @section('desc','Tempor erat elitr rebum at clita diam amet diam et eos erat ipsum lorem sit') --}}

@section('content')

    <!-- Testimonial Start -->
    <div class="container">
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Panduan</h6>
            <h1 class="mb-5">GuideBook</h1>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <h4 class="mb-3">Pengelolaan Sampah</h4>
                <!-- Pengertian -->
                <div class="accordion" id="ecostayGuidebook">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingPengertian">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePengertian" aria-expanded="true" aria-controls="collapsePengertian">
                                Mengenal Sampah Daur Ulang
                            </button>
                        </h2>
                        <div id="collapsePengertian" class="accordion-collapse collapse show" aria-labelledby="headingPengertian" data-bs-parent="#ecostayGuidebook">
                            <div class="accordion-body">
                                <p>Selamat datang di EcoStayLikupang! Kami sangat peduli terhadap kelestarian lingkungan dan mengajak Anda untuk turut serta dalam upaya pengelolaan sampah yang ramah lingkungan selama menginap di homestay kami. </p>
                                <p>Sampah daur ulang adalah sampah yang dapat diproses kembali untuk digunakan menjadi produk baru. Dengan mendaur ulang, kita dapat mengurangi jumlah sampah yang berakhir di tempat pembuangan akhir, menghemat sumber daya alam, dan mengurangi polusi. Di EcoStayLikupang, kami berkomitmen untuk mengedukasi dan menerapkan prinsip-prinsip daur ulang guna mendukung lingkungan yang lebih bersih dan berkelanjutan.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Pengelolahan -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingPengelolahan">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePengelolahan" aria-expanded="false" aria-controls="collapsePengelolahan">
                                Macam dan Jenis Sampah Daur Ulang
                            </button>
                        </h2>
                        <div id="collapsePengelolahan" class="accordion-collapse collapse" aria-labelledby="headingPengelolahan" data-bs-parent="#ecostayGuidebook">
                            <div class="accordion-body">
                                <ul>
                                    <li><strong>Plastik:</strong> Botol minuman, kantong plastik, bungkus makanan, dan produk plastik lainnya.</li>
                                    <li><strong>Kertas:</strong> Koran, majalah, karton, dan kertas tulis.</li>
                                    <li><strong>Logam:</strong> Kaleng minuman, kaleng makanan, dan produk logam lainnya.</li>
                                    <li><strong>Kaca:</strong> Botol kaca, toples, dan produk kaca lainnya.</li>
                                    <li><strong>Tekstil:</strong> Pakaian bekas, kain perca, dan produk tekstil lainnya.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Pemanfaatan -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingPemanfaatan">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePemanfaatan" aria-expanded="false" aria-controls="collapsePemanfaatan">
                                Pengelolaan Sampah Daur Ulang di Dalam Homestay
                            </button>
                        </h2>
                        <div id="collapsePemanfaatan" class="accordion-collapse collapse" aria-labelledby="headingPemanfaatan" data-bs-parent="#ecostayGuidebook">
                            <div class="accordion-body">
                                <ul>
                                    <li><strong>Tempat Sampah Terpisah:</strong> Setiap homestay dilengkapi dengan tempat sampah terpisah untuk plastik, kertas, logam, kaca, dan tekstil.</li>
                                    <li><strong>Edukasi Tamu:</strong> Kami menyediakan informasi dan poster edukatif di setiap homestay mengenai pentingnya daur ulang dan cara memisahkan sampah dengan benar.</li>
                                    <li><strong>Kerjasama dengan Pengepul Sampah:</strong> Sampah daur ulang yang terkumpul akan diambil oleh pengepul sampah yang bekerja sama dengan kami untuk diproses lebih lanjut.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingPengelolaan">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePengelolaan" aria-expanded="false" aria-controls="collapsePengelolaan">
                                Pengelolaan Sampah Organik
                            </button>
                        </h2>
                        <div id="collapsePengelolaan" class="accordion-collapse collapse" aria-labelledby="headingPengelolaan" data-bs-parent="#ecostayGuidebook">
                            <div class="accordion-body">
                                <p>Sampah organik terdiri dari sisa makanan, daun, dan bahan organik lainnya. Berikut adalah cara mengelola sampah organik di homestay:</p>
                                <ul>
                                    <li><strong>Kompos:</strong> Kami menyediakan komposter di setiap homestay untuk mengolah sampah organik menjadi kompos yang dapat digunakan sebagai pupuk alami.</li>
                                    <li><strong>Eco Enzim:</strong> Sisa buah dan sayuran dapat diolah menjadi eco enzim, cairan serbaguna yang berguna sebagai pembersih alami, pupuk, dan pengusir hama. Proses pembuatan eco enzim melibatkan fermentasi sampah organik dengan gula dan air selama 3 bulan.</li>
                                </ul>
                                <div class="ratio ratio-16x9 mt-3">
                                    <iframe src="https://www.youtube.com/embed/DFnfNErywYE" title="YouTube video" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingPengelolaana">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePengelolaana" aria-expanded="false" aria-controls="collapsePengelolaana">
                                Pengelolaan Sampah Anorganik
                            </button>
                        </h2>
                        <div id="collapsePengelolaana" class="accordion-collapse collapse" aria-labelledby="headingPengelolaana" data-bs-parent="#ecostayGuidebook">
                            <div class="accordion-body">
                                <p>Sampah anorganik mencakup plastik, kertas, logam, kaca, dan tekstil. Berikut adalah cara mengelola sampah anorganik di homestay:</p>
                                <ul>
                                    <li><strong>Ecobrick:</strong> Plastik yang tidak dapat didaur ulang dapat diolah menjadi ecobrick, yaitu botol plastik yang diisi penuh dengan limbah plastik non-biodegradable. Ecobrick dapat digunakan sebagai bahan bangunan yang ramah lingkungan.</li>
                                    <li><strong>Pemilahan dan Pengumpulan:</strong> Sampah anorganik lainnya dipilah dan dikumpulkan sesuai dengan jenisnya, lalu dikirim ke pusat daur ulang atau pengepul sampah.</li>
                                </ul>
                                <div class="ratio ratio-16x9 mt-3">
                                    <iframe src="https://www.youtube.com/embed/yTcaq6qoVVQ?si=LwNmvmgn-WdCmz0o" title="YouTube video" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTipsEfektif">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTipsEfektif" aria-expanded="false" aria-controls="collapseTipsEfektif">
                                Tips untuk Mendaur Ulang dengan Efektif
                            </button>
                        </h2>
                        <div id="collapseTipsEfektif" class="accordion-collapse collapse" aria-labelledby="headingTipsEfektif" data-bs-parent="#ecostayGuidebook">
                            <div class="accordion-body">
                                <p>Agar proses daur ulang lebih efektif, berikut beberapa tips yang dapat Anda terapkan:</p>
                                    <ul>
                                        <li>Pisahkan sampah daur ulang dari sampah lainnya di rumah Anda. Gunakan wadah yang berbeda untuk sampah plastik, kertas, logam, dan kaca.</li>
                                        <li>Bersihkan material daur ulang dari sisa makanan atau kontaminan lainnya sebelum dimasukkan ke tempat daur ulang.</li>
                                        <li>Ketahui jenis-jenis plastik yang dapat didaur ulang dan pisahkan sesuai dengan tipe resin.</li>
                                        <li>Dukung program daur ulang lokal dengan membawa sampah daur ulang ke pusat pengumpulan atau ikut serta dalam program pengumpulan di lingkungan Anda.</li>
                                        <li>Kurangi penggunaan produk sekali pakai dan pilih produk yang dapat didaur ulang atau terbuat dari bahan daur ulang.</li>
                                        <li>Edukasi keluarga dan teman-teman Anda tentang pentingnya daur ulang dan bagaimana melakukannya dengan benar.</li>
                                    </ul>
                                <p>Dengan menerapkan tips-tips ini, Anda dapat berkontribusi pada proses daur ulang yang lebih efisien dan bermanfaat bagi lingkungan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingM">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseM" aria-expanded="false" aria-controls="collapseM">
                                Manfaat Daur Ulang
                            </button>
                        </h2>
                        <div id="collapseM" class="accordion-collapse collapse" aria-labelledby="headingM" data-bs-parent="#ecostayGuidebook">
                            <div class="accordion-body">
                                <p>Daur ulang memiliki berbagai manfaat yang signifikan. Pertama, mengurangi jumlah sampah yang berakhir di tempat pembuangan akhir (TPA), sehingga memperpanjang umur TPA dan mengurangi kebutuhan lahan baru. Kedua, menghemat sumber daya alam karena bahan daur ulang menggantikan kebutuhan bahan baku baru. Ketiga, mengurangi polusi udara dan air yang disebabkan oleh proses pembuatan bahan baku baru. Keempat, menghemat energi, karena proses daur ulang umumnya menggunakan energi lebih sedikit dibandingkan produksi dari bahan baku baru. Selain itu, daur ulang dapat menciptakan lapangan pekerjaan dan mendukung perekonomian lokal. Dengan semua manfaat ini, daur ulang menjadi bagian penting dari upaya pelestarian lingkungan dan pembangunan berkelanjutan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <h4 class="mb-3 mt-5">Pelayanan Kami</h4>
                <div class="accordion" id="ecostayGuidebook">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingss">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsess" aria-expanded="false" aria-controls="collapsess">
                                Pengalaman yang Bisa Anda Dapatkan
                            </button>
                        </h2>
                        <div id="collapsess" class="accordion-collapse collapse" aria-labelledby="headingss" data-bs-parent="#ecostayGuidebook">
                            <div class="accordion-body">
                                <h5>HomeStay Ramah Lingkungan</h5>
                                <p>Kami menawarkan pengalaman menginap yang nyaman dan berkelanjutan terhadap pelestarian lingkungan. Homestay kami dirancang untuk meminimalkan dampak lingkungan dengan menggunakan praktik ramah lingkungan seperti pemanfaatan energi terbarukan, pengelolaan sampah yang efisien, serta penggunaan bahan-bahan yang dapat didaur ulang. Setiap tamu yang menginap akan mendapatkan panduan tentang cara menjaga lingkungan selama tinggal di homestay kami.</p>
                                <h5>Pengalaman Budaya Lokal</h5>
                                <p>Kami memberikan kesempatan unik bagi pengunjung untuk merasakan kehidupan sehari-hari dan tradisi masyarakat setempat. Dalam pengalaman budaya lokal ini, pengunjung dapat berpartisipasi dalam kegiatan seperti memasak makanan tradisional, belajar kerajinan tangan, mengikuti upacara adat, dan aktivitas lainnya yang memperkenalkan kekayaan budaya lokal. Ini adalah cara yang bagus untuk memahami dan menghargai warisan budaya setempat.</p>
                                <h5>Edukasi Lingkungan Hidup</h5>
                                <p>Kami berkomitmen untuk meningkatkan kesadaran dan pemahaman tentang pentingnya pelestarian lingkungan melalui program edukasi lingkungan hidup. Program ini mencakup workshop, seminar, dan kegiatan pendidikan lainnya yang dirancang untuk mengedukasi tamu dan masyarakat lokal tentang cara menjaga lingkungan, pentingnya daur ulang, serta manfaat dari praktik ramah lingkungan lainnya. Edukasi ini bertujuan untuk membentuk komunitas yang lebih sadar lingkungan dan berkelanjutan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingss1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsess1" aria-expanded="false" aria-controls="collapsess1">
                                Liburan Nyaman dan Proses untuk Memesan Homestay
                            </button>
                        </h2>
                        <div id="collapsess1" class="accordion-collapse collapse" aria-labelledby="headingss1" data-bs-parent="#ecostayGuidebook">
                            <div class="accordion-body">
                                <p>Agar proses Pemesanan lebih efektif, berikut beberapa tips yang dapat Anda terapkan:</p>
                                <ol>
                                    <li>Mengetahui Informasi Lokasi Liburan Yang Akan Anda Tujui</li>
                                    <p>Sebelum berangkat, pastikan Anda telah melakukan riset tentang lokasi liburan Anda. Ketahui objek wisata yang ingin dikunjungi, kondisi cuaca, budaya lokal, serta fasilitas yang tersedia di sekitar lokasi. Informasi ini akan membantu Anda mempersiapkan segala kebutuhan dengan lebih baik dan memastikan perjalanan Anda berjalan lancar.</p>
                                    <li>Mempersiapkan kebutuhan selama Liburan Berlangsung</li>
                                    <p>Buat daftar barang yang perlu Anda bawa selama liburan. Jangan lupa untuk membawa barang-barang esensial seperti pakaian yang sesuai dengan cuaca, obat-obatan pribadi, perlengkapan mandi, dan dokumen penting. Persiapan yang matang akan membuat liburan Anda lebih nyaman dan bebas dari stres.</p>
                                    <li>Mencari Informasi Homestay yang ada di website EcoStay</li>
                                    <p>Kunjungi situs web EcoStay untuk mencari informasi tentang homestay yang tersedia di lokasi liburan Anda. Bacalah ulasan dari tamu sebelumnya, periksa fasilitas yang ditawarkan, serta bandingkan harga untuk menemukan homestay yang paling sesuai dengan kebutuhan dan anggaran Anda. Situs web EcoStay menyediakan informasi lengkap dan akurat untuk membantu Anda membuat keputusan yang tepat.</p>
                                    <li>Menghubungi Pemilik Homestay dan melakukan transaksi</li>
                                    <p>Setelah menemukan homestay yang Anda inginkan, hubungi pemiliknya melalui kontak yang tersedia di situs web. Diskusikan detail pemesanan seperti tanggal check-in dan check-out, jumlah tamu, dan kebutuhan khusus lainnya. Pastikan Anda memahami syarat dan ketentuan yang berlaku sebelum melakukan transaksi pembayaran. Melakukan komunikasi yang jelas dengan pemilik homestay akan memastikan tidak ada kesalahpahaman selama Anda menginap.</p>
                                    <li>Selamat Menikmati Liburan anda, dan jagalah Kebersihan daerah sekitar</li>
                                    <p>Nikmati liburan Anda dengan sepenuhnya dan manfaatkan semua fasilitas yang tersedia di homestay. Ingatlah untuk selalu menjaga kebersihan lingkungan sekitar tempat Anda menginap. Buang sampah pada tempatnya, lakukan pemilahan sampah sesuai kategori, dan ikuti panduan pengelolaan sampah yang diberikan oleh pihak homestay. Dengan menjaga kebersihan, Anda tidak hanya membuat lingkungan lebih nyaman, tetapi juga berkontribusi pada pelestarian alam.</p>
                                </ol>
                                <p>Dengan menerapkan tips-tips ini, Anda dapat lebih efisien dalam mencari tempat tinggal selama liburan dan juga berkontribusi pada proses daur ulang yang lebih efisien dan bermanfaat bagi lingkungan. Persiapan yang baik dan kepedulian terhadap lingkungan akan membuat liburan Anda menjadi pengalaman yang menyenangkan dan berkesan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
@endsection
