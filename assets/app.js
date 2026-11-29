import 'bootstrap/dist/css/bootstrap.min.css';
import { Application, Controller } from '@hotwired/stimulus';
const app = Application.start();
app.register('confirm', class extends Controller {
  submit(event) { if (!window.confirm('Confirma a exclusão deste registro?')) event.preventDefault(); }
});
app.register('money', class extends Controller {
  format() {
    const raw = this.element.value.trim();
    // Não modifica entradas inválidas: o servidor informa o erro.
    if (!/^\d{1,10}(,\d{1,2})?$/.test(raw)) return;
    const [whole, cents = ''] = raw.split(',');
    this.element.value = whole.replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ',' + cents.padEnd(2, '0');
  }
});
