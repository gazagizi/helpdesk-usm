'use strict';
const csrf = document.querySelector('meta[name="csrf-token"]').content;

// Pesan khusus saat session login berakhir (tambahan dari modul agar 401 tidak membingungkan).
const SESSION_EXPIRED = 'Sesi login berakhir, silakan masuk lagi.';

Vue.createApp({
  data() {
    return {
      tickets: [], categories: window.helpdeskCategories,
      meta: {total: 0, current_page: 1, last_page: 1},
      q: '', status: '', priority: '', busy: false, message: '', errors: {},
      sessionExpired: false,
      form: {title: '', description: '', category_id: '', priority: 'medium'}
    };
  },
  computed: {
    visible() {
      const query = this.q.toLowerCase();
      // Filter judul AND status AND prioritas pada data halaman yang sudah dimuat.
      return this.tickets.filter(t =>
        t.title.toLowerCase().includes(query) &&
        (!this.status || t.status === this.status) &&
        (!this.priority || t.priority === this.priority));
    },
    // Jumlah tiket prioritas high pada data halaman yang dimuat (bukan seluruh database).
    highCount() {
      return this.tickets.filter(t => t.priority === 'high').length;
    },
    // Counter karakter judul untuk form, mengikuti batas maksimal 120 karakter.
    titleCounter() {
      return this.form.title.length + '/120';
    },
    canSave() {
      return this.form.title.length >= 5 && this.form.title.length <= 120 &&
        this.form.description.length >= 10 && this.form.description.length <= 2000 &&
        this.form.category_id !== '';
    }
  },
  methods: {
    async fetchPage() {
      const res = await fetch('/api/tickets', {
        credentials: 'same-origin', headers: {'Accept': 'application/json'}
      });
      if (res.status === 401) { this.sessionExpired = true; throw new Error(SESSION_EXPIRED); }
      if (!res.ok) throw new Error('Gagal memuat: HTTP ' + res.status);
      const payload = await res.json();
      this.tickets = payload.data;
      this.meta = payload.meta;
    },
    async load() {
      this.busy = true;
      this.message = 'Memuat...';
      try {
        await this.fetchPage();
        this.message = 'Data siap. Pencarian hanya untuk halaman pertama yang dimuat.';
      } catch (error) {
        this.tickets = [];
        this.meta = {total: 0, current_page: 1, last_page: 1};
        this.message = error.message;
      } finally { this.busy = false; }
    },
    async save() {
      if (!this.canSave || this.busy) return;
      this.busy = true;
      this.errors = {};
      this.message = 'Menyimpan...';
      let saved = false;
      try {
        const res = await fetch('/api/tickets', {
          method: 'POST', credentials: 'same-origin',
          headers: {'Accept': 'application/json', 'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf},
          body: JSON.stringify(this.form)
        });
        if (res.status === 422) {
          const payload = await res.json();
          this.errors = payload.errors;
          this.message = 'Periksa isian form.';
          return;
        }
        if (res.status === 401) { this.sessionExpired = true; throw new Error(SESSION_EXPIRED); }
        if (!res.ok) throw new Error('Gagal menyimpan: HTTP ' + res.status);
        saved = true;
        this.form = {title: '', description: '', category_id: '', priority: 'medium'};
        await this.fetchPage();
        this.message = 'Tiket berhasil dibuat; daftar telah dimuat ulang.';
      } catch (error) {
        this.message = saved
          ? 'Tiket sudah tersimpan, tetapi daftar gagal diperbarui. Muat ulang; jangan kirim ulang.'
          : error.message;
      } finally { this.busy = false; }
    }
  },
  mounted() { this.load(); }
}).mount('#vue-app');
