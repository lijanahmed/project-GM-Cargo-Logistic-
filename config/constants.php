<?php

define('SERVICE_LOGISTICS', 'logistics');
define('SERVICE_BUSINESS_TOUR', 'business_tour');
define('SERVICE_STUDENT', 'student_admission');
define('SERVICE_SOURCING', 'product_sourcing');
define('SERVICE_BUYING', 'buying_support');
define('SERVICE_CANTON', 'canton_fair');
define('SERVICE_VISA', 'visa_processing');

define('STATUS_PENDING', 'pending');
define('STATUS_REVIEWING', 'reviewing');
define('STATUS_PROCESSING', 'processing');
define('STATUS_COMPLETED', 'completed');
define('STATUS_REJECTED', 'rejected');

define('ALL_STATUSES', [
    'pending'    => 'Pending',
    'reviewing'  => 'Reviewing',
    'processing' => 'Processing',
    'completed'  => 'Completed',
    'rejected'   => 'Rejected',
]);

define('STATUS_COLORS', [
    'pending'    => '#f39c12',
    'reviewing'  => '#3498db',
    'processing' => '#9b59b6',
    'completed'  => '#27ae60',
    'rejected'   => '#e74c3c',
]);

define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024);
define('UPLOAD_ALLOWED_EXT', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);
define('UPLOAD_BASE_DIR', __DIR__ . '/../uploads/requests/');

define('ADMIN_EMAIL', 'gm.cargo.logistics@gmail.com');
define('COMPANY_NAME', 'GM Cargo & Logistics');
define('COMPANY_WHATSAPP', '+8801720481734');