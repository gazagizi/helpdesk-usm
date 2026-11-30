// Uji Presenter MVP tanpa DOM (Pertemuan 8).
// Cara pakai: login, buka http://127.0.0.1:8000/mvp, salin seluruh isi file ini ke Console DevTools.
// Hasil yang diharapkan: tidak ada pesan "Assertion failed" di Console.

{
  const fakeView = {
    on() {},
    setMessage(text) { this.message = text; },
    renderItems(rows) { this.rows = rows; }
  };
  const model = new TicketCollection([
    {id: 1, title: 'Contoh A', status: 'open', priority: 'high'},
    {id: 2, title: 'Contoh B', status: 'open', priority: 'low'},
    {id: 3, title: 'Contoh C', status: 'resolved', priority: 'high'}
  ]);
  const presenter = new TicketPresenter(model, fakeView, {});

  // Assertion 1: ada data yang cocok (status open AND prioritas high)
  presenter.status = 'open';
  presenter.priority = 'high';
  presenter.render();
  console.assert(fakeView.rows.length === 1 && fakeView.rows[0].id === 1,
    'open + high harus tepat satu, yaitu id 1');

  // Assertion 2: nol data cocok (status resolved AND prioritas low)
  presenter.status = 'resolved';
  presenter.priority = 'low';
  presenter.render();
  console.assert(fakeView.rows.length === 0, 'resolved + low harus nol data');

  console.log('Uji fake view selesai.');
}
