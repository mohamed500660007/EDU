// AdminLTE RTL JavaScript
import jQuery from 'jquery';
import 'bootstrap';

// Make jQuery available globally
window.$ = window.jQuery = jQuery;

// Initialize AdminLTE when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AdminLTE
    if (typeof window.AdminLTE !== 'undefined') {
        window.AdminLTE.init();
    }
    
    // RTL-specific adjustments
    initializeRTL();
});

function initializeRTL() {
    // Fix dropdown menus for RTL
    $('.dropdown-menu').addClass('dropdown-menu-left');
    
    // Fix sidebar toggle for RTL
    $('[data-widget="pushmenu"]').on('click', function() {
        $('body').toggleClass('sidebar-collapse');
    });
    
    // Fix search widget for RTL
    $('[data-widget="sidebar-search"]').on('submit', function(e) {
        e.preventDefault();
        const searchValue = $(this).find('input').val();
        if (searchValue) {
            // Implement search functionality
            console.log('Searching for:', searchValue);
        }
    });
    
    // Fix fullscreen toggle
    $('[data-widget="fullscreen"]').on('click', function() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    });
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Initialize popovers
    $('[data-toggle="popover"]').popover();
    
    // Custom file input
    $('.custom-file-input').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });
    
    // Initialize data tables if exists
    if (typeof $.fn.DataTable !== 'undefined') {
        $('.dataTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json'
            }
        });
    }
    
    // Initialize charts if Chart.js exists
    if (typeof Chart !== 'undefined') {
        Chart.defaults.font.family = "'Cairo', sans-serif";
        Chart.defaults.rtl = true;
    }
}

// Export for use in other modules
export { initializeRTL };
