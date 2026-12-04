<?php
/**
 * Krira - Google Cloud Firestore / Firebase Configuration
 */

return [
    // Firebase Project ID
    'project_id' => 'krira-a93e7',

    // Firebase Web API Key
    'api_key' => 'AIzaSyCC7jajAUdmQQ6c9qrsdMuM70ep_WMh_JM',

    // Firebase Auth Domain
    'auth_domain' => 'krira-a93e7.firebaseapp.com',

    // Firebase Storage Bucket
    'storage_bucket' => 'krira-a93e7.firebasestorage.app',

    // Firebase Messaging Sender ID
    'messaging_sender_id' => '387902118409',

    // Firebase App ID
    'app_id' => '1:387902118409:web:729b6bec6280a13a9776d8',

    // Firebase Measurement ID
    'measurement_id' => 'G-E51GCYLXRP',

    // Firestore Database name (usually '(default)')
    'database_id' => '(default)',

    // Firestore Collection Names
    'collections' => [
        'orders'   => 'orders',
        'products' => 'products',
        'users'    => 'users',
    ],

    // Local Fallback Storage file (used when network or credentials are restricted)
    'fallback_file' => __DIR__ . '/../data/orders.json',
    'users_fallback_file' => __DIR__ . '/../data/users.json',
];
