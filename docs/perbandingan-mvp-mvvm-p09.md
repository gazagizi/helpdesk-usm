# Perbandingan MVP (Backbone) dan MVVM (Vue)

Pada panel MVP dengan Backbone, yang mengatur kapan tampilan berubah adalah Presenter. View hanya meneruskan event, misalnya saat dropdown status atau prioritas diganti. Presenter lalu menyimpan filter, menyaring data dari collection, dan memanggil view.renderItems(). Saat mengerjakannya saya sadar, kalau Presenter lupa memanggil render, tampilan tidak berubah walaupun datanya sudah berubah. Kelebihannya, alur ini mudah diuji dengan fake view tanpa DOM.

Pada panel Vue saya tidak menulis perintah render sama sekali. Input pencarian, status, dan prioritas cukup dihubungkan ke state dengan v-model, lalu computed visible dan highCount dihitung ulang sendiri. Kodenya lebih pendek, tetapi proses pembaruan tampilannya tidak terlihat langsung di kode karena diatur oleh reaktivitas Vue.

Ada satu kekurangan yang sama di kedua panel. Filter hanya bekerja pada 10 tiket di halaman pertama. Saat saya mencari kata “gangguan” di panel Vue hanya muncul 5 tiket, padahal API menemukan 6 karena satu tiket ada di halaman kedua. Supaya mencakup semua data, filter sebaiknya dikirim ke API lewat parameter q, status, dan priority, bukan disaring di browser.
