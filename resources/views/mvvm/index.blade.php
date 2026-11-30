@extends('layouts.app')
@section('content')
<div class="page-head">
  <div>
    <h1>Panel tiket — Vue</h1>
    <p>Vue 3 dengan state reaktif. Pencarian dan filter berlaku pada halaman data yang dimuat.</p>
  </div>
</div>
<div id="vue-app">
  <div class="card toolbar">
    <label>Cari judul pada halaman ini <input v-model="q"></label>
    <label>Status
      <select v-model="status">
        <option value="">Semua</option>
        <option>open</option><option>in_progress</option><option>resolved</option>
      </select>
    </label>
    <label>Prioritas
      <select v-model="priority">
        <option value="">Semua</option>
        <option>low</option><option>medium</option><option>high</option>
      </select>
    </label>
    <button @click="load" :disabled="busy">Muat ulang</button>
  </div>
  <p role="status" class="status-line">@{{ message }} <a v-if="sessionExpired" href="{{ route('login') }}">Masuk lagi</a></p>
  <p class="status-line">@{{ visible.length }} dari @{{ tickets.length }} tiket halaman ini;
     @{{ meta.total }} total milik Anda.</p>
  <p class="status-line">Prioritas high di halaman ini: @{{ highCount }} tiket</p>
  <ul class="panel-list">
    <li v-for="ticket in visible" :key="ticket.id">
      @{{ ticket.title }} | @{{ ticket.status }} | @{{ ticket.priority }}
    </li>
    <li v-if="visible.length === 0">Tidak ada hasil pada halaman ini.</li>
  </ul>

  <div class="card form-card vue-form">
    <h2>Buat tiket baru</h2>
    <form @submit.prevent="save">
      <label>Judul <input v-model.trim="form.title" minlength="5" maxlength="120" required>
        <small class="counter">@{{ titleCounter }}</small>
      </label>
      <label>Kategori
        <select v-model="form.category_id" required>
          <option value="">Pilih kategori</option>
          <option v-for="category in categories" :key="category.id" :value="category.id">
            @{{ category.name }}
          </option>
        </select>
      </label>
      <label>Deskripsi
        <textarea v-model.trim="form.description" minlength="10" maxlength="2000" required></textarea>
      </label>
      <label>Prioritas
        <select v-model="form.priority"><option>low</option><option>medium</option><option>high</option></select>
      </label>
      <ul class="error vue-errors" role="alert">
        <li v-for="(messages, field) in errors" :key="field">
          @{{ field }}: @{{ messages.join(', ') }}
        </li>
      </ul>
      <button type="submit" :disabled="busy || !canSave">Simpan</button>
    </form>
  </div>
</div>
<script>window.helpdeskCategories = @json($categories);</script>
<script src="{{ asset('vendor/vue-3.5.13.global.prod.js') }}"></script>
<script src="{{ asset('js/mvvm.js') }}"></script>
@endsection
