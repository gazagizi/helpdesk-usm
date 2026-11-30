@csrf
<label>Judul
  <input name="title" value="{{ old('title', $ticket->title) }}"
         minlength="5" maxlength="120" required>
</label>
@error('title')<p class="error">{{ $message }}</p>@enderror
<label>Kategori
  <select name="category_id" required>
    <option value="">Pilih kategori</option>
    @foreach($categories as $category)
    <option value="{{ $category->id }}"
      @selected((string)old('category_id', $ticket->category_id) === (string)$category->id)>
      {{ $category->name }}
    </option>
    @endforeach
  </select>
</label>
@error('category_id')<p class="error">{{ $message }}</p>@enderror
<label>Deskripsi
  <textarea name="description" minlength="10" maxlength="2000" required>{{ old('description', $ticket->description) }}</textarea>
</label>
@error('description')<p class="error">{{ $message }}</p>@enderror
<label>Prioritas
  <select name="priority">
    @foreach(['low', 'medium', 'high'] as $priority)
    <option value="{{ $priority }}" @selected(old('priority', $ticket->priority) === $priority)>
      {{ $priority }}
    </option>
    @endforeach
  </select>
</label>
<ul class="hint">
  <li><strong>low</strong>: tidak mendesak, bisa ditangani dalam beberapa hari.</li>
  <li><strong>medium</strong>: mengganggu, tapi masih ada cara lain untuk sementara.</li>
  <li><strong>high</strong>: menghambat kuliah atau praktikum, perlu segera ditangani.</li>
</ul>
@error('priority')<p class="error">{{ $message }}</p>@enderror
@if($ticket->exists)
<label>Status
  <select name="status">
    @foreach(['open','in_progress','resolved'] as $status)
    <option value="{{ $status }}" @selected(old('status', $ticket->status) === $status)>
      {{ $status }}
    </option>
    @endforeach
  </select>
</label>
@endif
<button type="submit">Simpan</button>
