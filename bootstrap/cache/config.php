<?php return array (
  'broadcasting' => 
  array (
    'default' => 'null',
    'connections' => 
    array (
      'reverb' => 
      array (
        'driver' => 'reverb',
        'key' => NULL,
        'secret' => NULL,
        'app_id' => NULL,
        'options' => 
        array (
          'host' => NULL,
          'port' => 443,
          'scheme' => 'https',
          'useTLS' => true,
        ),
        'client_options' => 
        array (
        ),
      ),
      'pusher' => 
      array (
        'driver' => 'pusher',
        'key' => '',
        'secret' => '',
        'app_id' => '',
        'options' => 
        array (
          'cluster' => 'mt1',
          'host' => 'api-mt1.pusher.com',
          'port' => '443',
          'scheme' => 'https',
          'encrypted' => true,
          'useTLS' => true,
        ),
        'client_options' => 
        array (
        ),
      ),
      'ably' => 
      array (
        'driver' => 'ably',
        'key' => NULL,
      ),
      'log' => 
      array (
        'driver' => 'log',
      ),
      'null' => 
      array (
        'driver' => 'null',
      ),
    ),
  ),
  'concurrency' => 
  array (
    'default' => 'process',
  ),
  'cors' => 
  array (
    'paths' => 
    array (
      0 => 'api/*',
      1 => 'sanctum/csrf-cookie',
    ),
    'allowed_methods' => 
    array (
      0 => '*',
    ),
    'allowed_origins' => 
    array (
      0 => '*',
    ),
    'allowed_origins_patterns' => 
    array (
    ),
    'allowed_headers' => 
    array (
      0 => '*',
    ),
    'exposed_headers' => 
    array (
    ),
    'max_age' => 0,
    'supports_credentials' => false,
  ),
  'hashing' => 
  array (
    'driver' => 'bcrypt',
    'bcrypt' => 
    array (
      'rounds' => 12,
      'verify' => true,
      'limit' => NULL,
    ),
    'argon' => 
    array (
      'memory' => 65536,
      'threads' => 1,
      'time' => 4,
      'verify' => true,
    ),
    'rehash_on_login' => true,
  ),
  'view' => 
  array (
    'paths' => 
    array (
      0 => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\resources\\views',
    ),
    'compiled' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\framework\\views',
  ),
  'app' => 
  array (
    'name' => 'Test',
    'env' => 'local',
    'debug' => true,
    'url' => 'http://127.0.0.1:8000',
    'frontend_url' => 'http://localhost:3000',
    'asset_url' => NULL,
    'timezone' => 'Asia/Kolkata',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'cipher' => 'AES-256-CBC',
    'key' => 'base64:rLbQjS8zH0ElxJiSGalbHLFmzuqpdL0zUVMls6opGTs=',
    'previous_keys' => 
    array (
    ),
    'maintenance' => 
    array (
      'driver' => 'file',
      'store' => 'database',
    ),
    'providers' => 
    array (
      0 => 'Illuminate\\Auth\\AuthServiceProvider',
      1 => 'Illuminate\\Broadcasting\\BroadcastServiceProvider',
      2 => 'Illuminate\\Bus\\BusServiceProvider',
      3 => 'Illuminate\\Cache\\CacheServiceProvider',
      4 => 'Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider',
      5 => 'Illuminate\\Concurrency\\ConcurrencyServiceProvider',
      6 => 'Illuminate\\Cookie\\CookieServiceProvider',
      7 => 'Illuminate\\Database\\DatabaseServiceProvider',
      8 => 'Illuminate\\Encryption\\EncryptionServiceProvider',
      9 => 'Illuminate\\Filesystem\\FilesystemServiceProvider',
      10 => 'Illuminate\\Foundation\\Providers\\FoundationServiceProvider',
      11 => 'Illuminate\\Hashing\\HashServiceProvider',
      12 => 'Illuminate\\Mail\\MailServiceProvider',
      13 => 'Illuminate\\Notifications\\NotificationServiceProvider',
      14 => 'Illuminate\\Pagination\\PaginationServiceProvider',
      15 => 'Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider',
      16 => 'Illuminate\\Pipeline\\PipelineServiceProvider',
      17 => 'Illuminate\\Queue\\QueueServiceProvider',
      18 => 'Illuminate\\Redis\\RedisServiceProvider',
      19 => 'Illuminate\\Session\\SessionServiceProvider',
      20 => 'Illuminate\\Translation\\TranslationServiceProvider',
      21 => 'Illuminate\\Validation\\ValidationServiceProvider',
      22 => 'Illuminate\\View\\ViewServiceProvider',
      23 => 'App\\Providers\\AppServiceProvider',
    ),
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Arr' => 'Illuminate\\Support\\Arr',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
      'Benchmark' => 'Illuminate\\Support\\Benchmark',
      'Blade' => 'Illuminate\\Support\\Facades\\Blade',
      'Broadcast' => 'Illuminate\\Support\\Facades\\Broadcast',
      'Bus' => 'Illuminate\\Support\\Facades\\Bus',
      'Cache' => 'Illuminate\\Support\\Facades\\Cache',
      'Concurrency' => 'Illuminate\\Support\\Facades\\Concurrency',
      'Config' => 'Illuminate\\Support\\Facades\\Config',
      'Context' => 'Illuminate\\Support\\Facades\\Context',
      'Cookie' => 'Illuminate\\Support\\Facades\\Cookie',
      'Crypt' => 'Illuminate\\Support\\Facades\\Crypt',
      'Date' => 'Illuminate\\Support\\Facades\\Date',
      'DB' => 'Illuminate\\Support\\Facades\\DB',
      'Eloquent' => 'Illuminate\\Database\\Eloquent\\Model',
      'Event' => 'Illuminate\\Support\\Facades\\Event',
      'File' => 'Illuminate\\Support\\Facades\\File',
      'Gate' => 'Illuminate\\Support\\Facades\\Gate',
      'Hash' => 'Illuminate\\Support\\Facades\\Hash',
      'Http' => 'Illuminate\\Support\\Facades\\Http',
      'Js' => 'Illuminate\\Support\\Js',
      'Lang' => 'Illuminate\\Support\\Facades\\Lang',
      'Log' => 'Illuminate\\Support\\Facades\\Log',
      'Mail' => 'Illuminate\\Support\\Facades\\Mail',
      'Notification' => 'Illuminate\\Support\\Facades\\Notification',
      'Number' => 'Illuminate\\Support\\Number',
      'Password' => 'Illuminate\\Support\\Facades\\Password',
      'Process' => 'Illuminate\\Support\\Facades\\Process',
      'Queue' => 'Illuminate\\Support\\Facades\\Queue',
      'RateLimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
      'Redirect' => 'Illuminate\\Support\\Facades\\Redirect',
      'Request' => 'Illuminate\\Support\\Facades\\Request',
      'Response' => 'Illuminate\\Support\\Facades\\Response',
      'Route' => 'Illuminate\\Support\\Facades\\Route',
      'Schedule' => 'Illuminate\\Support\\Facades\\Schedule',
      'Schema' => 'Illuminate\\Support\\Facades\\Schema',
      'Session' => 'Illuminate\\Support\\Facades\\Session',
      'Storage' => 'Illuminate\\Support\\Facades\\Storage',
      'Str' => 'Illuminate\\Support\\Str',
      'Uri' => 'Illuminate\\Support\\Uri',
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
      'Vite' => 'Illuminate\\Support\\Facades\\Vite',
    ),
  ),
  'auth' => 
  array (
    'defaults' => 
    array (
      'guard' => 'web',
      'passwords' => 'users',
    ),
    'guards' => 
    array (
      'web' => 
      array (
        'driver' => 'session',
        'provider' => 'users',
      ),
      'sanctum' => 
      array (
        'driver' => 'sanctum',
        'provider' => NULL,
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\User',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'table' => 'password_reset_tokens',
        'expire' => 60,
        'throttle' => 60,
      ),
    ),
    'password_timeout' => 10800,
  ),
  'auth_otp' => 
  array (
    'phone_column' => 'MobileNo',
    'otp_length' => 6,
    'otp_ttl_minutes' => 15,
    'max_attempts' => 3,
    'resend_seconds' => 60,
    'send_limit' => 5,
    'send_window_min' => 15,
    'sms' => 
    array (
      'driver' => 'http',
      'url' => 'http://www.canlog.in/api/mt/SendSMS',
      'user' => 'HOMSAZ1234',
      'password' => 'HOM1234SAZ',
      'sender_id' => 'HOMSAZ',
      'channel' => 'Trans',
      'dlt_template_id' => NULL,
      'template' => 'Dear {name} your OTP for HomeSaaz official App login is {otp}.Valid for 1 minutes. Do not share it with anyone. HOMESAAZ',
    ),
  ),
  'cache' => 
  array (
    'default' => 'file',
    'stores' => 
    array (
      'array' => 
      array (
        'driver' => 'array',
        'serialize' => false,
      ),
      'session' => 
      array (
        'driver' => 'session',
        'key' => '_cache',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'connection' => NULL,
        'table' => 'cache',
        'lock_connection' => NULL,
        'lock_table' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\framework/cache/data',
        'lock_path' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\framework/cache/data',
      ),
      'memcached' => 
      array (
        'driver' => 'memcached',
        'persistent_id' => NULL,
        'sasl' => 
        array (
          0 => NULL,
          1 => NULL,
        ),
        'options' => 
        array (
        ),
        'servers' => 
        array (
          0 => 
          array (
            'host' => '127.0.0.1',
            'port' => 11211,
            'weight' => 100,
          ),
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'cache',
        'lock_connection' => 'default',
      ),
      'dynamodb' => 
      array (
        'driver' => 'dynamodb',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'table' => 'cache',
        'endpoint' => NULL,
      ),
      'octane' => 
      array (
        'driver' => 'octane',
      ),
      'failover' => 
      array (
        'driver' => 'failover',
        'stores' => 
        array (
          0 => 'database',
          1 => 'array',
        ),
      ),
    ),
    'prefix' => 'test-cache-',
  ),
  'crm' => 
  array (
    'crm_token' => '',
  ),
  'database' => 
  array (
    'default' => 'sqlsrv',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'url' => NULL,
        'database' => 'Webhomesaaz',
        'prefix' => '',
        'foreign_key_constraints' => true,
        'busy_timeout' => NULL,
        'journal_mode' => NULL,
        'synchronous' => NULL,
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'url' => NULL,
        'host' => 'Web.homesaaz.in',
        'port' => '1433',
        'database' => 'Webhomesaaz',
        'username' => 'sa',
        'password' => 'anilharsh@5762',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => NULL,
        'options' => 
        array (
        ),
      ),
      'mariadb' => 
      array (
        'driver' => 'mariadb',
        'url' => NULL,
        'host' => 'Web.homesaaz.in',
        'port' => '1433',
        'database' => 'Webhomesaaz',
        'username' => 'sa',
        'password' => 'anilharsh@5762',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => NULL,
        'options' => 
        array (
        ),
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'url' => NULL,
        'host' => 'Web.homesaaz.in',
        'port' => '1433',
        'database' => 'Webhomesaaz',
        'username' => 'sa',
        'password' => 'anilharsh@5762',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'search_path' => 'public',
        'sslmode' => 'prefer',
      ),
      'sqlsrv' => 
      array (
        'driver' => 'sqlsrv',
        'url' => NULL,
        'host' => 'Web.homesaaz.in',
        'port' => '1433',
        'database' => 'Webhomesaaz',
        'username' => 'sa',
        'password' => 'anilharsh@5762',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'encrypt' => 'yes',
        'trust_server_certificate' => true,
      ),
      'pearlstay' => 
      array (
        'driver' => 'sqlsrv',
        'url' => NULL,
        'host' => 'Web.homesaaz.in',
        'port' => '1433',
        'database' => 'PEARLSTAY',
        'username' => 'sa',
        'password' => 'anilharsh@5762',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'encrypt' => 'yes',
        'trust_server_certificate' => true,
      ),
    ),
    'migrations' => 
    array (
      'table' => 'migrations',
      'update_date_on_publish' => true,
    ),
    'redis' => 
    array (
      'client' => 'phpredis',
      'options' => 
      array (
        'cluster' => 'redis',
        'prefix' => 'test-database-',
        'persistent' => false,
      ),
      'default' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'username' => NULL,
        'password' => NULL,
        'port' => '6379',
        'database' => '0',
      ),
      'cache' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'username' => NULL,
        'password' => NULL,
        'port' => '6379',
        'database' => '1',
      ),
    ),
  ),
  'field_permissions' => 
  array (
    'enabled' => false,
    'routes' => 
    array (
      'stock' => 
      array (
        0 => 'HSStock',
        1 => 'ItemDet',
      ),
      'api/stock' => 
      array (
        0 => 'HSStock',
        1 => 'ItemDet',
      ),
      'itemstock' => 
      array (
        0 => 'HSStock',
        1 => 'ItemDet',
        2 => 'ItemStockUpdateDis',
      ),
      'api/itemstock' => 
      array (
        0 => 'HSStock',
        1 => 'ItemDet',
        2 => 'ItemStockUpdateDis',
      ),
      'uploadgateentrybill' => 
      array (
        0 => 'VendorInvoices',
      ),
      'api/uploadgateentrybill' => 
      array (
        0 => 'VendorInvoices',
      ),
      'pendingrent' => 
      array (
        0 => 'PendingRent',
      ),
      'api/pendingrent' => 
      array (
        0 => 'PendingRent',
      ),
      'api/homestay/pending-rent' => 
      array (
        0 => 'PendingRent',
      ),
      'studentdetails' => 
      array (
        0 => 'StudentDetails',
      ),
      'api/studentdetails' => 
      array (
        0 => 'StudentDetails',
      ),
      'api/homestay/student-details' => 
      array (
        0 => 'StudentDetails',
      ),
      'bedoccupancy' => 
      array (
        0 => 'BedOccupancy',
      ),
      'api/bedoccupancy' => 
      array (
        0 => 'BedOccupancy',
      ),
      'api/homestay/bed-occupancy' => 
      array (
        0 => 'BedOccupancy',
      ),
      'newstudent' => 
      array (
        0 => 'StudentNewAdmission',
      ),
      'api/newstudent' => 
      array (
        0 => 'StudentNewAdmission',
      ),
      'api/homestay/new-student' => 
      array (
        0 => 'StudentNewAdmission',
      ),
      'locations' => 
      array (
        0 => 'Location',
      ),
      'api/locations' => 
      array (
        0 => 'Location',
      ),
      'grn' => 
      array (
        0 => 'GRN',
      ),
      'api/grn' => 
      array (
        0 => 'GRN',
      ),
      'gateentry' => 
      array (
        0 => 'GateEntry',
      ),
      'api/gateentry' => 
      array (
        0 => 'GateEntry',
      ),
    ),
    'virtual_fields' => 
    array (
      'GRN' => 
      array (
        0 => 'GRNID',
        1 => 'GmNo',
        2 => 'Supplier',
        3 => 'FloorName',
        4 => 'GmDate',
        5 => 'GmAmount',
        6 => 'BillAmount',
        7 => 'TotMRP',
        8 => 'LocationID',
        9 => 'ItemCode',
        10 => 'ItemName',
        11 => 'Qty',
        12 => 'Rate',
        13 => 'MRP',
        14 => 'Amount',
        15 => 'DesignName',
        16 => 'Color',
        17 => 'Size',
        18 => 'Unit',
        19 => 'HSNCode',
        20 => 'GST',
      ),
      'GateEntry' => 
      array (
        0 => 'GRNID',
        1 => 'GmNo',
        2 => 'Supplier',
        3 => 'FloorName',
        4 => 'GmDate',
        5 => 'GmAmount',
        6 => 'BillAmount',
        7 => 'TotMRP',
        8 => 'LocationID',
        9 => 'ItemCode',
        10 => 'ItemName',
        11 => 'Qty',
        12 => 'Rate',
        13 => 'MRP',
        14 => 'Amount',
        15 => 'DesignName',
        16 => 'Color',
        17 => 'Size',
        18 => 'Unit',
        19 => 'HSNCode',
        20 => 'GST',
      ),
    ),
    'aliases' => 
    array (
      'HSStock' => 
      array (
        'ProductName' => 
        array (
          0 => 'Product',
        ),
        'DesignName' => 
        array (
          0 => 'Design',
        ),
        'StkQty' => 
        array (
          0 => 'Quantity',
          1 => 'Qty',
          2 => 'StockQty',
        ),
        'ACost' => 
        array (
          0 => 'Cost',
        ),
        'HSNCODE' => 
        array (
          0 => 'HSN Code',
          1 => 'HSNCode',
        ),
        'SectionName' => 
        array (
          0 => 'Section',
        ),
        'CompanyName' => 
        array (
          0 => 'Company',
        ),
      ),
      'ItemDet' => 
      array (
        'QualityName' => 
        array (
          0 => 'Quality',
        ),
        'SerialNo' => 
        array (
          0 => 'Serial No',
        ),
        'SupplierName' => 
        array (
          0 => 'Supplier',
        ),
        'SupplierMobileNo' => 
        array (
          0 => 'Supplier Mobile',
        ),
        'ContactPerson' => 
        array (
          0 => 'Contact Person',
        ),
      ),
      'PendingRent' => 
      array (
        'LocationName' => 
        array (
          0 => 'Location',
        ),
        'RentAmount' => 
        array (
          0 => 'Rent Amount',
        ),
        'RecAmount' => 
        array (
          0 => 'Received Amount',
          1 => 'Rec Amount',
        ),
        'BalAmount' => 
        array (
          0 => 'Balance Amount',
          1 => 'Bal Amount',
        ),
        'RentDate' => 
        array (
          0 => 'Rent Date',
        ),
        'StudentImage' => 
        array (
          0 => 'Image',
        ),
      ),
      'StudentDetails' => 
      array (
        'StudentName' => 
        array (
          0 => 'Student Name',
          1 => 'Name',
        ),
        'RoomNo' => 
        array (
          0 => 'Room No',
        ),
        'BedNo' => 
        array (
          0 => 'Bed No',
        ),
        'RentAmt' => 
        array (
          0 => 'Rent Amount',
          1 => 'Rent',
        ),
        'RentDate' => 
        array (
          0 => 'Rent Date',
        ),
        'MobileNo' => 
        array (
          0 => 'Mobile',
          1 => 'Mobile No',
        ),
        'FatherName' => 
        array (
          0 => 'Father Name',
        ),
        'StartingDate' => 
        array (
          0 => 'Starting Date',
          1 => 'Start Date',
        ),
        'EndingDate' => 
        array (
          0 => 'Ending Date',
          1 => 'End Date',
        ),
        'StudentImage' => 
        array (
          0 => 'Image',
        ),
      ),
      'BedOccupancy' => 
      array (
        'LocationName' => 
        array (
          0 => 'Location',
        ),
        'Letout' => 
        array (
          0 => 'Occupied',
          1 => 'Let Out',
        ),
        'Vacant' => 
        array (
          0 => 'Vacant',
        ),
        'TOTALBED' => 
        array (
          0 => 'Total Bed',
          1 => 'Total Beds',
        ),
      ),
      'StudentNewAdmission' => 
      array (
        'FirstName' => 
        array (
          0 => 'First Name',
        ),
        'LastName' => 
        array (
          0 => 'Last Name',
        ),
        'MobileNo' => 
        array (
          0 => 'Mobile',
          1 => 'Mobile No',
        ),
        'FatherName' => 
        array (
          0 => 'Father Name',
        ),
        'MotherName' => 
        array (
          0 => 'Mother Name',
        ),
        'FatherMobileNo' => 
        array (
          0 => 'Father Mobile',
          1 => 'Father Mobile No',
        ),
        'MotherMobileNo' => 
        array (
          0 => 'Mother Mobile',
          1 => 'Mother Mobile No',
        ),
      ),
      'VendorInvoices' => 
      array (
        'ImagePath' => 
        array (
          0 => 'Image',
        ),
        'ApprovalStatus' => 
        array (
          0 => 'Status',
        ),
        'ApprovedByAdminID' => 
        array (
          0 => 'Approved By Admin ID',
        ),
        'CreatedDate' => 
        array (
          0 => 'Created Date',
        ),
        'ApprovalNotes' => 
        array (
          0 => 'Notes',
          1 => 'Approval Notes',
        ),
      ),
      'DocumentPrint' => 
      array (
        'DocID' => 
        array (
          0 => 'id',
        ),
        'DocNo' => 
        array (
          0 => 'BillNo',
          1 => 'docNo',
          2 => 'Document No',
          3 => 'Bill No',
        ),
        'DocType' => 
        array (
          0 => 'DocTypeName',
          1 => 'docType',
          2 => 'Document Type',
        ),
        'VendorName' => 
        array (
          0 => 'AccountName',
          1 => 'vendorName',
          2 => 'Vendor Name',
          3 => 'Account Name',
        ),
        'ItemCode' => 
        array (
          0 => 'itemCode',
          1 => 'Item Code',
        ),
        'DocDate' => 
        array (
          0 => 'DocumentDate',
          1 => 'docDate',
          2 => 'Document Date',
        ),
        'LOCATION' => 
        array (
          0 => 'Location',
          1 => 'location',
        ),
        'Docpdf' => 
        array (
          0 => 'hasPdf',
          1 => 'PDF',
        ),
      ),
      'DocType' => 
      array (
        'DocTypeID' => 
        array (
          0 => 'Document Type ID',
        ),
        'DocTypeName' => 
        array (
          0 => 'Document Type',
        ),
      ),
      'Location' => 
      array (
        'LocationID' => 
        array (
          0 => 'Location ID',
        ),
        'Locationcode' => 
        array (
          0 => 'Location Code',
          1 => 'Code',
        ),
        'LocationName' => 
        array (
          0 => 'Location Name',
          1 => 'Name',
        ),
        'LocationAddress' => 
        array (
          0 => 'Address',
        ),
        'QRCODE' => 
        array (
          0 => 'QR Code',
        ),
      ),
    ),
    'always_visible_keys' => 
    array (
      0 => 'success',
      1 => 'status',
      2 => 'message',
      3 => 'error',
      4 => 'draw',
      5 => 'recordsTotal',
      6 => 'recordsFiltered',
      7 => 'total',
      8 => 'current_page',
      9 => 'last_page',
      10 => 'per_page',
      11 => 'data',
      12 => 'items',
      13 => 'stats',
      14 => 'locationCodes',
      15 => 'activeLocationCodes',
      16 => 'allowed_fields',
      17 => 'is_admin',
      18 => '_field_permissions',
      19 => 'DT_RowIndex',
      20 => 'RowNum',
      21 => 'Action',
      22 => 'actions',
      23 => 'url',
      24 => 'route',
      25 => 'download_url',
      26 => 'ID',
      27 => 'Id',
      28 => 'id',
      29 => 'GRNID',
      30 => 'GmID',
      31 => 'ItemDetID',
      32 => 'HsStockID',
      33 => 'RentPendingID',
      34 => 'StudentdetID',
      35 => 'BedOccID',
      36 => 'NewAdmissionID',
      37 => 'DocID',
      38 => 'LocationID',
    ),
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\app/private',
        'serve' => true,
        'throw' => false,
        'report' => false,
      ),
      'public' => 
      array (
        'driver' => 'local',
        'root' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\app/public',
        'url' => 'http://127.0.0.1:8000/storage',
        'visibility' => 'public',
        'throw' => false,
        'report' => false,
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => '',
        'secret' => '',
        'region' => 'us-east-1',
        'bucket' => '',
        'url' => NULL,
        'endpoint' => NULL,
        'use_path_style_endpoint' => false,
        'throw' => false,
        'report' => false,
      ),
    ),
    'links' => 
    array (
      'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\public\\storage' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\app/public',
    ),
  ),
  'floor_sales' => 
  array (
    'cache_seconds' => 600,
    'cache_seconds_today' => 120,
    'max_days' => 92,
  ),
  'image' => 
  array (
    'driver' => 'Intervention\\Image\\Drivers\\Gd\\Driver',
    'options' => 
    array (
      'autoOrientation' => true,
      'decodeAnimation' => true,
      'blendingColor' => 'ffffff',
      'strip' => false,
    ),
  ),
  'invoice_letterheads' => 
  array (
    'location_map' => 
    array (
      8 => 'ljp',
      10 => 'rjc',
      11 => 'fbd',
      14 => 'hse',
      17 => 'ls',
      26 => 'hsd',
      27 => 'noida',
      28 => 'hse',
      29 => 'av',
    ),
    'default' => 'ljp',
    'slip_map' => 
    array (
      8 => 'ljp',
      10 => 'rjc',
      11 => 'fbd',
      17 => 'ls',
      26 => 'hsd',
      27 => 'noida',
      29 => 'av',
    ),
    'slip_default' => 'ljp',
    'full_page_map' => 
    array (
      26 => 
      array (
        'cashMemo' => 'hsd',
        'bookReceipt' => 'hsd',
        'receipt' => 'hsd',
      ),
      14 => 
      array (
        'cashMemo' => 'hse',
        'creditCardInvoice' => 'hse',
        'bookReceipt' => 'hse',
        'receipt' => 'hse',
        'creditNote' => 'hse',
      ),
      28 => 
      array (
        'cashMemo' => 'hse',
        'creditCardInvoice' => 'hse',
        'bookReceipt' => 'hse',
        'receipt' => 'hse',
        'creditNote' => 'hse',
      ),
    ),
    'templates' => 
    array (
      'ljp' => 
      array (
        'name' => 'HomeSaaz (Lajpat Nagar)',
        'state' => 'DELHI',
        'doc_initial' => 'LJP',
        'background' => 'images/letterheads/ljp_full.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 297,
        ),
        'items' => 
        array (
          'top' => 91.0,
          'bottom' => 240.0,
          'row_h' => 6.0,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 4.6,
              3 => 13.5,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'item_code',
              1 => 'Item Code',
              2 => 13.5,
              3 => 36.1,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 36.1,
              3 => 57.1,
              4 => 'center',
            ),
            3 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 57.1,
              3 => 98.5,
              4 => 'left',
            ),
            4 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 98.5,
              3 => 114.3,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 114.3,
              3 => 135.6,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 135.6,
              3 => 152.9,
              4 => 'center',
            ),
            7 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 152.9,
              3 => 178.7,
              4 => 'right',
            ),
            8 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 178.7,
              3 => 197.5,
              4 => 'right',
            ),
          ),
        ),
        'party' => 
        array (
          0 => 7.6,
          1 => 44.0,
          2 => 94,
          3 => 36,
        ),
        'invoice' => 
        array (
          0 => 119.4,
          1 => 44.0,
          2 => 86,
          3 => 36,
        ),
        'invoice_pkt_sales' => true,
        'totals' => 
        array (
          0 => 122,
          1 => 161.0,
          2 => 74,
        ),
        'gst_box' => 
        array (
          0 => 7.6,
          1 => 172.0,
        ),
      ),
      'rjc' => 
      array (
        'name' => 'Rajco Handloom House',
        'state' => 'DELHI',
        'doc_initial' => 'RJC',
        'background' => 'images/letterheads/rjc_full.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 297,
        ),
        'items' => 
        array (
          'top' => 88.6,
          'bottom' => 248.5,
          'row_h' => 6.2,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No.',
              2 => 6.3,
              3 => 19.0,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'item_code',
              1 => 'Item Code',
              2 => 19.0,
              3 => 39.9,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 39.9,
              3 => 61.7,
              4 => 'center',
            ),
            3 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 61.7,
              3 => 101.3,
              4 => 'left',
            ),
            4 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 101.3,
              3 => 116.6,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 116.6,
              3 => 136.9,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 136.9,
              3 => 155.7,
              4 => 'center',
            ),
            7 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 155.7,
              3 => 178.3,
              4 => 'right',
            ),
            8 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 178.3,
              3 => 193.4,
              4 => 'right',
            ),
          ),
        ),
        'party' => 
        array (
          0 => 10.2,
          1 => 44.5,
          2 => 96,
          3 => 33,
        ),
        'invoice' => 
        array (
          0 => 121.9,
          1 => 44.5,
          2 => 81,
          3 => 33,
        ),
        'invoice_pkt_sales' => true,
        'totals' => 
        array (
          0 => 136,
          1 => 222,
          2 => 68,
        ),
        'gst_box' => 
        array (
          0 => 2.0,
          1 => 222.0,
        ),
      ),
      'ls' => 
      array (
        'name' => 'Live n Style',
        'state' => 'DELHI',
        'doc_initial' => 'LS',
        'background' => 'images/letterheads/ls_full.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 297,
        ),
        'items' => 
        array (
          'top' => 88.0,
          'bottom' => 256.0,
          'row_h' => 6.2,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 6.3,
              3 => 19.6,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'item_code',
              1 => 'Item Code',
              2 => 19.6,
              3 => 44.4,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 44.4,
              3 => 97.7,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 97.7,
              3 => 121.3,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 121.3,
              3 => 140.4,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 140.4,
              3 => 169.1,
              4 => 'right',
            ),
            6 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 169.1,
              3 => 202.0,
              4 => 'right',
            ),
          ),
        ),
        'party' => 
        array (
          0 => 6.3,
          1 => 44.5,
          2 => 100,
          3 => 33,
        ),
        'header_values' => 
        array (
          0 => 
          array (
            'key' => 'CMNo',
            'x' => 142.2,
            'y' => 44.6,
          ),
          1 => 
          array (
            'key' => 'CMDate',
            'x' => 142.2,
            'y' => 52.0,
          ),
          2 => 
          array (
            'key' => 'SalManID',
            'x' => 142.2,
            'y' => 59.4,
          ),
          3 => 
          array (
            'key' => 'SiteManName',
            'x' => 142.2,
            'y' => 66.7,
          ),
          4 => 
          array (
            'key' => 'AuthBY',
            'x' => 142.2,
            'y' => 73.8,
          ),
        ),
        'totals' => 
        array (
          0 => 135,
          1 => 226,
          2 => 68,
        ),
        'gst_box' => 
        array (
          0 => 6.3,
          1 => 226.0,
        ),
      ),
      'hsd' => 
      array (
        'name' => 'HomeSaaz Decorators',
        'doc_initial' => 'HSD',
        'background' => 'images/letterheads/hsd_inv_full.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 297,
        ),
        'items' => 
        array (
          'top' => 69.0,
          'bottom' => 230.0,
          'row_h' => 6.0,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 1.5,
              3 => 17.5,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'item_code',
              1 => 'Item Code',
              2 => 17.5,
              3 => 39.3,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 39.3,
              3 => 67.3,
              4 => 'center',
            ),
            3 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 67.3,
              3 => 98.4,
              4 => 'left',
            ),
            4 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 98.4,
              3 => 122.7,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 122.7,
              3 => 141.2,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 141.2,
              3 => 159.8,
              4 => 'center',
            ),
            7 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 159.8,
              3 => 181.7,
              4 => 'right',
            ),
            8 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 181.7,
              3 => 202.0,
              4 => 'right',
            ),
          ),
        ),
        'party_compact' => true,
        'party_no_label' => true,
        'invoice_pkt_sales' => true,
        'party' => 
        array (
          0 => 6.0,
          1 => 40.0,
          2 => 128.0,
          3 => 16.0,
        ),
        'invoice' => 
        array (
          0 => 135.0,
          1 => 41.0,
          2 => 60.0,
          3 => 14.0,
        ),
        'totals' => 
        array (
          0 => 128.0,
          1 => 206.0,
          2 => 74,
        ),
        'gst_box' => 
        array (
          0 => 8.0,
          1 => 206.0,
        ),
      ),
      'hsd_cm' => 
      array (
        'name' => 'HomeSaaz Decorators cash memo (A4)',
        'doc_initial' => 'HSD',
        'background' => 'images/letterheads/hsd_cm_full.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 297,
        ),
        'items' => 
        array (
          'top' => 110.0,
          'bottom' => 200.0,
          'row_h' => 6.0,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 2.5,
              3 => 17.5,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 17.5,
              3 => 47.7,
              4 => 'center',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 47.7,
              3 => 87.8,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 87.8,
              3 => 114.6,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 114.6,
              3 => 131.8,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 131.8,
              3 => 152.5,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 152.5,
              3 => 179.3,
              4 => 'right',
            ),
            7 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 179.3,
              3 => 202.0,
              4 => 'right',
            ),
          ),
        ),
        'compact' => true,
        'party' => 
        array (
          0 => 6.0,
          1 => 96.0,
          2 => 120.0,
          3 => 12.0,
        ),
        'invoice' => 
        array (
          0 => 140.0,
          1 => 96.0,
          2 => 60.0,
          3 => 12.0,
        ),
        'invoice_pkt_sales' => true,
        'totals' => 
        array (
          0 => 128.0,
          1 => 176.0,
          2 => 72,
        ),
        'gst_box' => 
        array (
          0 => 8.0,
          1 => 176.0,
        ),
      ),
      'fbd' => 
      array (
        'name' => 'Home Saaz NCR (Faridabad)',
        'state' => 'HARYANA',
        'doc_initial' => 'FBD',
        'background' => 'images/letterheads/fbd_full.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 297,
        ),
        'items' => 
        array (
          'top' => 82.0,
          'bottom' => 234.0,
          'row_h' => 6.0,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 1.0,
              3 => 10.0,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'item_code',
              1 => 'Item Code',
              2 => 10.0,
              3 => 31.6,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 31.6,
              3 => 58.4,
              4 => 'center',
            ),
            3 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 58.4,
              3 => 92.0,
              4 => 'left',
            ),
            4 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 92.0,
              3 => 110.5,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 110.5,
              3 => 132.9,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 132.9,
              3 => 152.7,
              4 => 'center',
            ),
            7 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 152.7,
              3 => 176.2,
              4 => 'right',
            ),
            8 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 176.2,
              3 => 202.0,
              4 => 'right',
            ),
          ),
        ),
        'party' => 
        array (
          0 => 8.0,
          1 => 45.0,
          2 => 112.0,
          3 => 27.0,
        ),
        'invoice' => 
        array (
          0 => 128.0,
          1 => 45.0,
          2 => 71.0,
          3 => 27.0,
        ),
        'invoice_pkt_sales' => true,
        'totals' => 
        array (
          0 => 128.0,
          1 => 210.0,
          2 => 71,
        ),
        'gst_box' => 
        array (
          0 => 8.0,
          1 => 210.0,
        ),
      ),
      'noida' => 
      array (
        'name' => 'Home Saaz NOIDA',
        'state' => 'UTTAR PRADESH',
        'doc_initial' => 'NOIDA',
        'background' => 'images/letterheads/noida_full.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 297,
        ),
        'items' => 
        array (
          'top' => 90.0,
          'bottom' => 235.0,
          'row_h' => 6.0,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 1.5,
              3 => 17.5,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'item_code',
              1 => 'Item Code',
              2 => 17.5,
              3 => 39.3,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 39.3,
              3 => 67.3,
              4 => 'center',
            ),
            3 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 67.3,
              3 => 98.4,
              4 => 'left',
            ),
            4 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 98.4,
              3 => 122.7,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 122.7,
              3 => 141.2,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 141.2,
              3 => 159.8,
              4 => 'center',
            ),
            7 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 159.8,
              3 => 181.7,
              4 => 'right',
            ),
            8 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 181.7,
              3 => 202.0,
              4 => 'right',
            ),
          ),
        ),
        'party' => 
        array (
          0 => 8.0,
          1 => 44.0,
          2 => 115.0,
          3 => 34.0,
        ),
        'invoice' => 
        array (
          0 => 130.0,
          1 => 44.0,
          2 => 70.0,
          3 => 34.0,
        ),
        'invoice_pkt_sales' => true,
        'totals' => 
        array (
          0 => 132.0,
          1 => 213.0,
          2 => 70,
        ),
        'gst_box' => 
        array (
          0 => 8.0,
          1 => 213.0,
        ),
      ),
      'hse' => 
      array (
        'name' => 'HomeSaaz Enterprises (Kirti Nagar / Mansarovar Garden)',
        'state' => 'DELHI',
        'doc_initial' => 'HS-RGN',
        'background' => 'images/letterheads/hse_full.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 297,
        ),
        'items' => 
        array (
          'top' => 86.0,
          'bottom' => 225.0,
          'row_h' => 6.0,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 2.0,
              3 => 10.0,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'item_code',
              1 => 'Item Code',
              2 => 10.0,
              3 => 32.0,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 32.0,
              3 => 58.0,
              4 => 'center',
            ),
            3 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 58.0,
              3 => 100.0,
              4 => 'left',
            ),
            4 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 100.0,
              3 => 113.0,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 113.0,
              3 => 134.0,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 134.0,
              3 => 154.0,
              4 => 'center',
            ),
            7 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 154.0,
              3 => 180.0,
              4 => 'right',
            ),
            8 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 180.0,
              3 => 199.0,
              4 => 'right',
            ),
          ),
        ),
        'party' => 
        array (
          0 => 8.0,
          1 => 40.0,
          2 => 112.0,
          3 => 34.0,
        ),
        'invoice' => 
        array (
          0 => 128.0,
          1 => 40.0,
          2 => 71.0,
          3 => 34.0,
        ),
        'invoice_pkt_sales' => true,
        'totals' => 
        array (
          0 => 128.0,
          1 => 218.0,
          2 => 71,
        ),
        'gst_box' => 
        array (
          0 => 8.0,
          1 => 218.0,
        ),
      ),
      'av' => 
      array (
        'name' => '37 Avenue',
        'doc_initial' => 'AV',
        'background' => 'images/letterheads/av_full.jpg',
        'page' => 
        array (
          0 => 297,
          1 => 198,
        ),
        'items' => 
        array (
          'top' => 70.0,
          'bottom' => 160.0,
          'row_h' => 5.8,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 8.0,
              3 => 20.0,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 20.0,
              3 => 50.0,
              4 => 'center',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 50.0,
              3 => 135.0,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 135.0,
              3 => 152.0,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 152.0,
              3 => 172.0,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 172.0,
              3 => 188.0,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 188.0,
              3 => 212.0,
              4 => 'right',
            ),
            7 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 212.0,
              3 => 240.0,
              4 => 'right',
            ),
          ),
        ),
        'compact' => true,
        'party_fields' => 
        array (
          0 => 'name',
          1 => 'address',
          2 => 'city',
        ),
        'party' => 
        array (
          0 => 8.0,
          1 => 56.0,
          2 => 110,
          3 => 22,
        ),
        'invoice' => 
        array (
          0 => 180.0,
          1 => 10.0,
          2 => 70,
          3 => 25,
        ),
        'invoice_pkt_sales' => true,
        'totals' => 
        array (
          0 => 170,
          1 => 150.0,
          2 => 68,
        ),
        'gst_box' => 
        array (
          0 => 8.0,
          1 => 150.0,
        ),
      ),
    ),
    'slip_templates' => 
    array (
      'ljp' => 
      array (
        'name' => 'HomeSaaz LJP slip',
        'state' => 'DELHI',
        'doc_initial' => 'LJP',
        'background' => 'images/letterheads/ljp_slip.jpg',
        'page' => 
        array (
          0 => 207.4,
          1 => 137.1,
        ),
        'items' => 
        array (
          'top' => 28.9,
          'bottom' => 82.0,
          'row_h' => 5.5,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 0.0,
              3 => 10.2,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 10.2,
              3 => 43.2,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 43.2,
              3 => 82.1,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 82.1,
              3 => 93.1,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 93.1,
              3 => 110.9,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 110.9,
              3 => 131.2,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 131.2,
              3 => 154.9,
              4 => 'right',
            ),
            7 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 154.9,
              3 => 175.3,
              4 => 'right',
            ),
          ),
        ),
        'compact' => true,
        'party' => 
        array (
          0 => 24.0,
          1 => 8.4,
          2 => 72.0,
          3 => 12.2,
        ),
        'invoice' => 
        array (
          0 => 98.0,
          1 => 8.4,
          2 => 30.0,
          3 => 12.2,
        ),
        'totals' => 
        array (
          0 => 122,
          1 => 86.0,
          2 => 52,
        ),
        'gst_box' => 
        array (
          0 => 4.0,
          1 => 74.0,
        ),
      ),
      'rjc' => 
      array (
        'name' => 'Rajco slip',
        'state' => 'DELHI',
        'doc_initial' => 'RJC',
        'background' => 'images/letterheads/rjc_slip.jpg',
        'page' => 
        array (
          0 => 209.9,
          1 => 140.2,
        ),
        'items' => 
        array (
          'top' => 44.0,
          'bottom' => 82.0,
          'row_h' => 5.5,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'Sr.No',
              2 => 0.0,
              3 => 17.5,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'item_code',
              1 => 'Item Code',
              2 => 17.5,
              3 => 35.2,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 35.2,
              3 => 87.3,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'qty',
              1 => 'Qty',
              2 => 87.3,
              3 => 104.2,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 104.2,
              3 => 118.3,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 118.3,
              3 => 149.5,
              4 => 'right',
            ),
            6 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 149.5,
              3 => 177.3,
              4 => 'right',
            ),
          ),
        ),
        'compact' => true,
        'party' => 
        array (
          0 => 6.7,
          1 => 35.0,
          2 => 100,
          3 => 9.0,
        ),
        'party_fields' => 
        array (
          0 => 'name',
          1 => 'address',
          2 => 'city',
        ),
        'totals' => 
        array (
          0 => 116,
          1 => 86.0,
          2 => 62,
        ),
        'gst_box' => 
        array (
          0 => 4.0,
          1 => 86.0,
        ),
      ),
      'ls' => 
      array (
        'name' => 'Live n Style slip',
        'state' => 'DELHI',
        'doc_initial' => 'LS',
        'background' => 'images/letterheads/ls_slip.jpg',
        'page' => 
        array (
          0 => 209.9,
          1 => 140.2,
        ),
        'items' => 
        array (
          'top' => 47.5,
          'bottom' => 96.0,
          'row_h' => 5.5,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 0.0,
              3 => 13.0,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 13.0,
              3 => 35.7,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 35.7,
              3 => 87.3,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 87.3,
              3 => 102.9,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 102.9,
              3 => 120.1,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 120.1,
              3 => 135.7,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 135.7,
              3 => 160.0,
              4 => 'right',
            ),
            7 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 160.0,
              3 => 180.5,
              4 => 'right',
            ),
          ),
        ),
        'compact' => true,
        'party' => 
        array (
          0 => 6.7,
          1 => 31.5,
          2 => 100,
          3 => 14.5,
        ),
        'invoice' => 
        array (
          0 => 111.0,
          1 => 31.5,
          2 => 60,
          3 => 14.5,
        ),
        'totals' => 
        array (
          0 => 127,
          1 => 100.0,
          2 => 56,
        ),
        'gst_box' => 
        array (
          0 => 6.0,
          1 => 100.0,
        ),
      ),
      'hsd' => 
      array (
        'name' => 'HomeSaaz Decorators slip',
        'doc_initial' => 'HSD',
        'background' => 'images/letterheads/hsd_slip.jpg',
        'page' => 
        array (
          0 => 209.9,
          1 => 140.2,
        ),
        'items' => 
        array (
          'top' => 42.0,
          'bottom' => 82.0,
          'row_h' => 5.5,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 4.2,
              3 => 15.2,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 15.2,
              3 => 49.1,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 49.1,
              3 => 84.6,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 84.6,
              3 => 95.6,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 95.6,
              3 => 113.4,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 113.4,
              3 => 133.7,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 133.7,
              3 => 157.4,
              4 => 'right',
            ),
            7 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 157.4,
              3 => 176.1,
              4 => 'right',
            ),
          ),
        ),
        'compact' => true,
        'party' => 
        array (
          0 => 6.7,
          1 => 33.5,
          2 => 101.6,
          3 => 8.0,
        ),
        'party_fields' => 
        array (
          0 => 'name',
          1 => 'city',
        ),
        'invoice' => 
        array (
          0 => 118.5,
          1 => 33.5,
          2 => 52,
          3 => 8.5,
        ),
        'invoice_pkt_sales' => true,
        'totals' => 
        array (
          0 => 118.5,
          1 => 84.0,
          2 => 52,
        ),
        'gst_box' => 
        array (
          0 => 4.0,
          1 => 74.0,
        ),
      ),
      'fbd' => 
      array (
        'name' => 'Home Saaz NCR slip (Faridabad)',
        'state' => 'HARYANA',
        'doc_initial' => 'FBD',
        'background' => 'images/letterheads/fbd_slip.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 153.0,
        ),
        'items' => 
        array (
          'top' => 32.0,
          'bottom' => 95.0,
          'row_h' => 5.5,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 4.2,
              3 => 15.2,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 15.2,
              3 => 49.1,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 49.1,
              3 => 84.6,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 84.6,
              3 => 95.6,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 95.6,
              3 => 113.4,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 113.4,
              3 => 133.7,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 133.7,
              3 => 157.4,
              4 => 'right',
            ),
            7 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 157.4,
              3 => 176.1,
              4 => 'right',
            ),
          ),
        ),
        'compact' => true,
        'party' => 
        array (
          0 => 4.0,
          1 => 20.0,
          2 => 60.0,
          3 => 4.0,
        ),
        'party_fields' => 
        array (
        ),
        'invoice_pkt_sales' => false,
        'totals' => 
        array (
          0 => 118.5,
          1 => 96.0,
          2 => 52,
        ),
        'gst_box' => 
        array (
          0 => 4.0,
          1 => 90.0,
        ),
      ),
      'noida' => 
      array (
        'name' => 'Home Saaz NOIDA slip',
        'state' => 'UTTAR PRADESH',
        'doc_initial' => 'NOIDA',
        'background' => 'images/letterheads/noida_slip.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 140.2,
        ),
        'items' => 
        array (
          'top' => 29.0,
          'bottom' => 78.0,
          'row_h' => 5.5,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 4.2,
              3 => 15.2,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 15.2,
              3 => 49.1,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 49.1,
              3 => 84.6,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 84.6,
              3 => 95.6,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 95.6,
              3 => 113.4,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 113.4,
              3 => 133.7,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 133.7,
              3 => 157.4,
              4 => 'right',
            ),
            7 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 157.4,
              3 => 176.1,
              4 => 'right',
            ),
          ),
        ),
        'compact' => true,
        'party' => 
        array (
          0 => 4.0,
          1 => 20.0,
          2 => 60.0,
          3 => 4.0,
        ),
        'party_fields' => 
        array (
        ),
        'invoice_pkt_sales' => false,
        'totals' => 
        array (
          0 => 118.5,
          1 => 80.0,
          2 => 52,
        ),
        'gst_box' => 
        array (
          0 => 4.0,
          1 => 68.0,
        ),
      ),
      'av' => 
      array (
        'name' => '37 Avenue slip',
        'doc_initial' => 'AV',
        'background' => 'images/letterheads/av_slip.jpg',
        'page' => 
        array (
          0 => 210,
          1 => 140.2,
        ),
        'items' => 
        array (
          'top' => 47.0,
          'bottom' => 100.0,
          'row_h' => 5.6,
          'columns' => 
          array (
            0 => 
            array (
              0 => 'sno',
              1 => 'S.No',
              2 => 0.0,
              3 => 12.5,
              4 => 'center',
            ),
            1 => 
            array (
              0 => 'hsn',
              1 => 'HSN Code',
              2 => 12.5,
              3 => 40.0,
              4 => 'left',
            ),
            2 => 
            array (
              0 => 'desc',
              1 => 'Description',
              2 => 40.0,
              3 => 73.0,
              4 => 'left',
            ),
            3 => 
            array (
              0 => 'gst',
              1 => 'GST%',
              2 => 73.0,
              3 => 96.3,
              4 => 'center',
            ),
            4 => 
            array (
              0 => 'qty',
              1 => 'Quantity',
              2 => 96.3,
              3 => 111.8,
              4 => 'center',
            ),
            5 => 
            array (
              0 => 'unit',
              1 => 'Unit',
              2 => 111.8,
              3 => 129.3,
              4 => 'center',
            ),
            6 => 
            array (
              0 => 'rate',
              1 => 'Rate',
              2 => 129.3,
              3 => 150.8,
              4 => 'right',
            ),
            7 => 
            array (
              0 => 'amount',
              1 => 'Amount',
              2 => 150.8,
              3 => 172.0,
              4 => 'right',
            ),
          ),
        ),
        'compact' => true,
        'party' => 
        array (
          0 => 3.0,
          1 => 37.5,
          2 => 110,
          3 => 11,
        ),
        'party_fields' => 
        array (
          0 => 'name',
          1 => 'address',
          2 => 'city',
        ),
        'invoice' => 
        array (
          0 => 80.0,
          1 => 15.0,
          2 => 45,
          3 => 14,
        ),
        'invoice_pkt_sales' => true,
        'totals' => 
        array (
          0 => 110,
          1 => 92.0,
          2 => 60,
        ),
        'gst_box' => 
        array (
          0 => 8.0,
          1 => 92.0,
        ),
      ),
    ),
  ),
  'logging' => 
  array (
    'default' => 'stack',
    'deprecations' => 
    array (
      'channel' => NULL,
      'trace' => false,
    ),
    'channels' => 
    array (
      'stack' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'single',
        ),
        'ignore_exceptions' => false,
      ),
      'single' => 
      array (
        'driver' => 'single',
        'path' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\logs/laravel.log',
        'level' => 'debug',
        'replace_placeholders' => true,
      ),
      'daily' => 
      array (
        'driver' => 'daily',
        'path' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\logs/laravel.log',
        'level' => 'debug',
        'days' => 14,
        'replace_placeholders' => true,
      ),
      'slack' => 
      array (
        'driver' => 'slack',
        'url' => NULL,
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => 'debug',
        'replace_placeholders' => true,
      ),
      'papertrail' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\SyslogUdpHandler',
        'handler_with' => 
        array (
          'host' => NULL,
          'port' => NULL,
          'connectionString' => 'tls://:',
        ),
        'processors' => 
        array (
          0 => 'Monolog\\Processor\\PsrLogMessageProcessor',
        ),
      ),
      'stderr' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\StreamHandler',
        'handler_with' => 
        array (
          'stream' => 'php://stderr',
        ),
        'formatter' => NULL,
        'processors' => 
        array (
          0 => 'Monolog\\Processor\\PsrLogMessageProcessor',
        ),
      ),
      'syslog' => 
      array (
        'driver' => 'syslog',
        'level' => 'debug',
        'facility' => 8,
        'replace_placeholders' => true,
      ),
      'errorlog' => 
      array (
        'driver' => 'errorlog',
        'level' => 'debug',
        'replace_placeholders' => true,
      ),
      'null' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\NullHandler',
      ),
      'emergency' => 
      array (
        'path' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\logs/laravel.log',
      ),
    ),
  ),
  'mail' => 
  array (
    'default' => 'smtp',
    'mailers' => 
    array (
      'smtp' => 
      array (
        'transport' => 'smtp',
        'scheme' => NULL,
        'url' => NULL,
        'host' => 'sandbox.smtp.mailtrap.io',
        'port' => '2525',
        'username' => 'a726e8fe317163',
        'password' => '11c394b52c070e',
        'timeout' => NULL,
        'local_domain' => '127.0.0.1',
      ),
      'ses' => 
      array (
        'transport' => 'ses',
      ),
      'postmark' => 
      array (
        'transport' => 'postmark',
      ),
      'resend' => 
      array (
        'transport' => 'resend',
      ),
      'sendmail' => 
      array (
        'transport' => 'sendmail',
        'path' => '/usr/sbin/sendmail -bs -i',
      ),
      'log' => 
      array (
        'transport' => 'log',
        'channel' => NULL,
      ),
      'array' => 
      array (
        'transport' => 'array',
      ),
      'failover' => 
      array (
        'transport' => 'failover',
        'mailers' => 
        array (
          0 => 'smtp',
          1 => 'log',
        ),
        'retry_after' => 60,
      ),
      'roundrobin' => 
      array (
        'transport' => 'roundrobin',
        'mailers' => 
        array (
          0 => 'ses',
          1 => 'postmark',
        ),
        'retry_after' => 60,
      ),
    ),
    'from' => 
    array (
      'address' => 'noreply@example.com',
      'name' => 'HomeSaaz',
    ),
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\resources\\views/vendor/mail',
      ),
    ),
  ),
  'queue' => 
  array (
    'default' => 'sync',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'connection' => NULL,
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
        'after_commit' => false,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => 0,
        'after_commit' => false,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => '',
        'secret' => '',
        'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
        'queue' => 'default',
        'suffix' => NULL,
        'region' => 'us-east-1',
        'after_commit' => false,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => NULL,
        'after_commit' => false,
      ),
      'deferred' => 
      array (
        'driver' => 'deferred',
      ),
      'failover' => 
      array (
        'driver' => 'failover',
        'connections' => 
        array (
          0 => 'database',
          1 => 'deferred',
        ),
      ),
    ),
    'batching' => 
    array (
      'database' => 'sqlsrv',
      'table' => 'job_batches',
    ),
    'failed' => 
    array (
      'driver' => 'database-uuids',
      'database' => 'sqlsrv',
      'table' => 'failed_jobs',
    ),
  ),
  'sanctum' => 
  array (
    'stateful' => 
    array (
      0 => 'localhost',
      1 => 'localhost:3000',
      2 => '127.0.0.1',
      3 => '127.0.0.1:8000',
      4 => '::1',
      5 => '127.0.0.1:8000',
    ),
    'guard' => 
    array (
      0 => 'web',
    ),
    'expiration' => NULL,
    'token_prefix' => '',
    'middleware' => 
    array (
      'authenticate_session' => 'Laravel\\Sanctum\\Http\\Middleware\\AuthenticateSession',
      'encrypt_cookies' => 'Illuminate\\Cookie\\Middleware\\EncryptCookies',
      'validate_csrf_token' => 'Illuminate\\Foundation\\Http\\Middleware\\ValidateCsrfToken',
    ),
  ),
  'services' => 
  array (
    'postmark' => 
    array (
      'token' => NULL,
    ),
    'resend' => 
    array (
      'key' => NULL,
    ),
    'ses' => 
    array (
      'key' => '',
      'secret' => '',
      'region' => 'us-east-1',
    ),
    'slack' => 
    array (
      'notifications' => 
      array (
        'bot_user_oauth_token' => NULL,
        'channel' => NULL,
      ),
    ),
  ),
  'session' => 
  array (
    'driver' => 'database',
    'lifetime' => 120,
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\framework/sessions',
    'connection' => NULL,
    'table' => 'sessions',
    'store' => NULL,
    'lottery' => 
    array (
      0 => 2,
      1 => 100,
    ),
    'cookie' => 'test_session',
    'path' => '/',
    'domain' => NULL,
    'secure' => NULL,
    'http_only' => true,
    'same_site' => 'lax',
    'partitioned' => false,
  ),
  'user_access' => 
  array (
    'modules' => 
    array (
      'all-stock-details' => 
      array (
        'label' => 'ALL STOCK DETAILS',
        'image' => 'ALL STOCK DETAILS.jpg',
        'icon' => 'bi-boxes',
        'route' => 'stock.list',
        'paths' => 
        array (
          0 => 'stock',
          1 => 'api/stock',
        ),
      ),
      'item-stock' => 
      array (
        'label' => 'ITEM STOCK',
        'image' => 'ITEM STOCK.jpg',
        'icon' => 'bi-box-seam',
        'route' => 'itemstock.list',
        'paths' => 
        array (
          0 => 'itemstock',
          1 => 'api/itemstock',
        ),
        'fields' => 
        array (
          'supplier_name' => 'Supplier Name',
          'supplier_mobile' => 'Supplier Mobile',
          'contact_person' => 'Contact Person',
          'markup' => 'Markup (%)',
          'markdown' => 'Markdown (%)',
          'discount' => 'Discount (+ Save Discount)',
          'dp_exclusive' => 'DP Exclusive',
          'mrp' => 'MRP (+ Save MRP)',
          'image_upload' => 'Image Upload',
        ),
      ),
      'vendor-invoice' => 
      array (
        'label' => 'UPLOAD GATE ENTRY BILL',
        'image' => 'UPLOAD BILL.png',
        'icon' => 'bi-receipt',
        'route' => 'uploadgateentrybill.list',
        'paths' => 
        array (
          0 => 'uploadgateentrybill',
          1 => 'api/uploadgateentrybill',
        ),
      ),
      'home-stay' => 
      array (
        'label' => 'ALFOHOMES',
        'image' => 'HOMESTAY.jpg',
        'icon' => 'bi-house-heart',
        'route' => 'homeStay.homeStay',
        'paths' => 
        array (
          0 => 'homestay',
          1 => 'pendingrent',
          2 => 'studentdetails',
          3 => 'bedoccupancy',
          4 => 'newstudent',
          5 => 'api/pendingrent',
          6 => 'api/studentdetails',
          7 => 'api/bedoccupancy',
          8 => 'api/newstudent',
          9 => 'api/homestay',
        ),
      ),
      'gate-entry' => 
      array (
        'label' => 'GATE ENTRY',
        'image' => 'GATE ENTRY.jpg',
        'icon' => 'bi-door-open',
        'route' => 'gateEntry.list',
        'paths' => 
        array (
          0 => 'gateentry',
          1 => 'api/gateentry',
        ),
      ),
      'grn' => 
      array (
        'label' => 'GRN',
        'image' => 'GRN.png',
        'icon' => 'bi-clipboard-check',
        'route' => 'grn.list',
        'paths' => 
        array (
          0 => 'grn',
          1 => 'api/grn',
        ),
      ),
      'attendance' => 
      array (
        'label' => 'ATTENDANCE',
        'image' => 'ATTENDANCE.jpg',
        'icon' => 'bi-people',
        'route' => 'attendance.list',
        'paths' => 
        array (
          0 => 'attendance',
          1 => 'api/attendance',
        ),
      ),
      'document-download' => 
      array (
        'label' => 'DOCUMENT DOWNLOAD',
        'image' => 'DOWNLOAD DOCUMENT.jpg',
        'icon' => 'bi-file-earmark-arrow-down',
        'route' => 'documentDownload.list',
        'paths' => 
        array (
          0 => 'documentdownload',
          1 => 'api/documentdownload',
        ),
      ),
      'daily-collection' => 
      array (
        'label' => 'DAILY COLLECTION',
        'image' => 'DAILY COLLECTION.jpg',
        'icon' => 'bi-cash-stack',
        'route' => 'dailyCollection.list',
        'paths' => 
        array (
          0 => 'dailycollection',
          1 => 'api/daily-collection',
        ),
      ),
      'pearl-stay' => 
      array (
        'label' => 'PEARL STAY',
        'image' => 'PEARL STAY.jpg',
        'icon' => 'bi-house-door',
        'route' => 'pearlStay.pearlStay',
        'paths' => 
        array (
          0 => 'pearlstay',
          1 => 'pearlpendingrent',
          2 => 'pearlstudentdetails',
          3 => 'pearlbedoccupancy',
          4 => 'pearlnewstudent',
          5 => 'api/pearlpendingrent',
          6 => 'api/pearlstudentdetails',
          7 => 'api/pearlbedoccupancy',
          8 => 'api/pearlnewstudent',
        ),
      ),
      'floor-wise-sales' => 
      array (
        'label' => 'FLOOR WISE SALES',
        'image' => 'FLOOR WISE SALES.jpg',
        'icon' => 'bi-graph-up',
        'route' => 'floorWiseSales.list',
        'paths' => 
        array (
          0 => 'floorwisesales',
          1 => 'api/floor-wise-sales',
        ),
      ),
    ),
    'shared_paths' => 
    array (
      0 => 'stock/image-proxy',
      1 => 'api/stock/image-proxy',
    ),
  ),
  'user_images' => 
  array (
    'fallback_base_url' => '',
  ),
  'dompdf' => 
  array (
    'show_warnings' => false,
    'public_path' => NULL,
    'convert_entities' => true,
    'options' => 
    array (
      'font_dir' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\fonts',
      'font_cache' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\fonts',
      'temp_dir' => 'C:\\Users\\helpt\\AppData\\Local\\Temp',
      'chroot' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz',
      'allowed_protocols' => 
      array (
        'data://' => 
        array (
          'rules' => 
          array (
          ),
        ),
        'file://' => 
        array (
          'rules' => 
          array (
          ),
        ),
        'http://' => 
        array (
          'rules' => 
          array (
          ),
        ),
        'https://' => 
        array (
          'rules' => 
          array (
          ),
        ),
      ),
      'artifactPathValidation' => NULL,
      'log_output_file' => NULL,
      'enable_font_subsetting' => false,
      'pdf_backend' => 'CPDF',
      'default_media_type' => 'screen',
      'default_paper_size' => 'a4',
      'default_paper_orientation' => 'portrait',
      'default_font' => 'serif',
      'dpi' => 96,
      'enable_php' => false,
      'enable_javascript' => true,
      'enable_remote' => false,
      'allowed_remote_hosts' => NULL,
      'font_height_ratio' => 1.1,
      'enable_html5_parser' => true,
    ),
  ),
  'excel' => 
  array (
    'exports' => 
    array (
      'chunk_size' => 1000,
      'pre_calculate_formulas' => false,
      'strict_null_comparison' => false,
      'csv' => 
      array (
        'delimiter' => ',',
        'enclosure' => '"',
        'line_ending' => '
',
        'use_bom' => false,
        'include_separator_line' => false,
        'excel_compatibility' => false,
        'output_encoding' => '',
        'test_auto_detect' => true,
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
    ),
    'imports' => 
    array (
      'read_only' => true,
      'ignore_empty' => false,
      'heading_row' => 
      array (
        'formatter' => 'slug',
      ),
      'csv' => 
      array (
        'delimiter' => NULL,
        'enclosure' => '"',
        'escape_character' => '\\',
        'contiguous' => false,
        'input_encoding' => 'guess',
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
      'cells' => 
      array (
        'middleware' => 
        array (
        ),
      ),
    ),
    'extension_detector' => 
    array (
      'xlsx' => 'Xlsx',
      'xlsm' => 'Xlsx',
      'xltx' => 'Xlsx',
      'xltm' => 'Xlsx',
      'xls' => 'Xls',
      'xlt' => 'Xls',
      'ods' => 'Ods',
      'ots' => 'Ods',
      'slk' => 'Slk',
      'xml' => 'Xml',
      'gnumeric' => 'Gnumeric',
      'htm' => 'Html',
      'html' => 'Html',
      'csv' => 'Csv',
      'tsv' => 'Csv',
      'pdf' => 'Dompdf',
    ),
    'value_binder' => 
    array (
      'default' => 'Maatwebsite\\Excel\\DefaultValueBinder',
    ),
    'cache' => 
    array (
      'driver' => 'memory',
      'batch' => 
      array (
        'memory_limit' => 60000,
      ),
      'illuminate' => 
      array (
        'store' => NULL,
      ),
      'default_ttl' => 10800,
    ),
    'transactions' => 
    array (
      'handler' => 'db',
      'db' => 
      array (
        'connection' => NULL,
      ),
    ),
    'temporary_files' => 
    array (
      'local_path' => 'C:\\xampp\\htdocs\\homeSaaz-complete\\homeSaaz\\storage\\framework/cache/laravel-excel',
      'local_permissions' => 
      array (
      ),
      'remote_disk' => NULL,
      'remote_prefix' => NULL,
      'force_resync_remote' => NULL,
    ),
  ),
  'tinker' => 
  array (
    'commands' => 
    array (
    ),
    'alias' => 
    array (
    ),
    'dont_alias' => 
    array (
      0 => 'App\\Nova',
    ),
  ),
);
