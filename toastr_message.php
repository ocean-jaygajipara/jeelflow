<?php
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'] ?? null;
    
    if($message_type == 'success') {
        echo "<script type='text/javascript'>
            $(document).ready(function() {
                toastr.options = {
                    'closeButton': true,
                    'progressBar': true,
                    'positionClass': 'toast-top-right'
                };
                toastr.success('$message', 'Success');
            });
        </script>";
    } else {
        echo "<script type='text/javascript'>
            $(document).ready(function() {
                toastr.options = {
                    'closeButton': true,
                    'progressBar': true,
                    'positionClass': 'toast-top-right'
                };
                toastr.error('$message', 'Error');
            });
        </script>";
    }

    // Unset the message after displaying it
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>