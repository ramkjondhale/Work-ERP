import './bootstrap'; // Laravel default (axios setup), keep if the file exists

// Bootstrap JS (dropdowns, modals, etc.)
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

// OverlayScrollbars must be global before AdminLTE loads
import * as OverlayScrollbarsGlobal from 'overlayscrollbars';
window.OverlayScrollbarsGlobal = OverlayScrollbarsGlobal;

// AdminLTE JS (sidebar, treeview, etc.)
import 'admin-lte/dist/js/adminlte.min.js';