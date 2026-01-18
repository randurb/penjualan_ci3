// Custom JavaScript for Sistem Penjualan

$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Initialize popovers
    $('[data-toggle="popover"]').popover();

    // Alert dismissal
    setTimeout(function() {
        $(".alert").fadeOut("slow", function() {
            $(this).remove();
        });
    }, 4000);
});

// Function to show loading state
function showLoading(element) {
    $(element).prop('disabled', true);
    $(element).html('<span class="spinner-border spinner-border-sm mr-2"></span>Loading...');
}

// Function to hide loading state
function hideLoading(element, text) {
    $(element).prop('disabled', false);
    $(element).html(text);
}

// Function to show alert
function showAlert(message, type) {
    var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
        message +
        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
        '<span aria-hidden="true">&times;</span>' +
        '</button>' +
        '</div>';
    
    $('body').prepend(alertHtml);
    
    setTimeout(function() {
        $(".alert").fadeOut("slow", function() {
            $(this).remove();
        });
    }, 4000);
}
