import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
// Import jQuery.
import $ from 'jquery';

// Make jQuery globally available for DataTables.
window.$ = window.jQuery = $;

// Import DataTables.
import DataTable from 'datatables.net-dt';

// Make DataTables available globally.
window.DataTable = DataTable;
