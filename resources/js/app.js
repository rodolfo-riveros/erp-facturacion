/**
 * Alpine.js viene incluido en Livewire 4: no se importa aparte.
 * Echo conecta con Reverb para comandas y cuentas en vivo.
 */
import './echo';
import Fuse from 'fuse.js';

// Búsqueda aproximada en la tableta (PED-04): tolera errores de escritura sin ir al servidor.
window.Fuse = Fuse;

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js'));
}
