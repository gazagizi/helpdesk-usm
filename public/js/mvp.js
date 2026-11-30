'use strict';

// ===== Model =====
const TicketModel = Backbone.Model.extend({});
const TicketCollection = Backbone.Collection.extend({
  model: TicketModel
});

// ===== View (pasif): hanya meneruskan event dan menjalankan perintah render =====
const TicketView = Backbone.View.extend({
  el: '#mvp',
  events: {
    'change .status': 'statusChanged',
    'change .priority': 'priorityChanged',
    'click .reload': 'reload'
  },
  statusChanged() { this.trigger('filter', this.$('.status').val()); },
  // View hanya meneruskan pilihan prioritas ke Presenter, tidak memfilter sendiri.
  priorityChanged() { this.trigger('priority', this.$('.priority').val()); },
  reload() { this.trigger('reload'); },
  setMessage(text) { this.$('.message').text(text); },
  renderItems(rows) {
    const list = this.$('.items').empty();
    if (rows.length === 0) {
      list.append($('<li>').text('Tidak ada tiket pada filter halaman ini.'));
      return;
    }
    rows.forEach(row => list.append(
      $('<li>').text(row.title + ' | ' + row.status + ' | ' + row.priority)
    ));
  }
});

// ===== Presenter: membaca model, menerapkan filter, memerintahkan view =====
class TicketPresenter {
  constructor(model, view, repository) {
    this.model = model;
    this.view = view;
    this.repository = repository;
    this.status = '';
    this.priority = '';
    view.on('filter', value => { this.status = value; this.render(); });
    view.on('priority', value => { this.priority = value; this.render(); });
    view.on('reload', () => this.load());
  }
  render() {
    // Filter status AND prioritas; nilai kosong berarti "Semua".
    const rows = this.model.toJSON().filter(row =>
      (!this.status || row.status === this.status) &&
      (!this.priority || row.priority === this.priority));
    this.view.renderItems(rows);
  }
  async load() {
    this.view.setMessage('Memuat...');
    try {
      const payload = await this.repository.list();
      this.model.reset(payload.data);
      this.render();
      this.view.setMessage(
        `Halaman ${payload.meta.current_page}/${payload.meta.last_page}; ` +
        `${payload.meta.total} tiket total. Filter berlaku pada halaman ini.`
      );
    } catch (error) {
      this.model.reset([]);
      this.render();
      this.view.setMessage(error.message);
    }
  }
}

// ===== Repository: satu-satunya bagian yang memanggil API =====
const ticketRepository = {
  async list() {
    const response = await fetch('/api/tickets', {
      credentials: 'same-origin', headers: {'Accept': 'application/json'}
    });
    if (!response.ok) throw new Error('Gagal memuat: HTTP ' + response.status);
    return response.json();
  }
};

// ===== Bootstrap =====
const ticketPresenter = new TicketPresenter(
  new TicketCollection(), new TicketView(), ticketRepository
);
ticketPresenter.load();
window.TicketPresenter = TicketPresenter;
window.TicketCollection = TicketCollection;
