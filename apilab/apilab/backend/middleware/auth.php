<?php
/**
 * Swagger/OpenAPI Documentation
 * Serves both the Swagger UI and the OpenAPI spec
 */

// If requesting the spec JSON
if (isset($_GET['spec'])) {
    header('Content-Type: application/json');
    echo json_encode(getOpenAPISpec(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

function getOpenAPISpec() {
    return [
        'openapi' => '3.0.3',
        'info' => [
            'title' => 'API Security Testing Lab',
            'description' => "An intentionally vulnerable REST API for learning and practicing API security testing.\n\n" .
                "---\n\n" .
                "## WARNING\n\n" .
                "This API contains **intentional security vulnerabilities** for educational purposes. **DO NOT** deploy this in production or on public networks.\n\n" .
                "---\n\n" .
                "## Modes\n\n" .
                "- **Vulnerable Mode** - All vulnerabilities active\n" .
                "- **Secure Mode** - Patched/hardened versions of the same APIs\n\n" .
                "## Authentication\n\n" .
                "Most endpoints require a JWT token. Obtain one via `POST /api/auth/login`. Pass it as:\n\n" .
                "`Authorization: Bearer <token>`",
            'version' => '1.0.0',
            'contact' => ['name' => 'Security Lab']
        ],
        'servers' => [
            ['url' => '/backend/api', 'description' => 'Local API Server']
        ],
        'components' => [
            'securitySchemes' => [
                'bearerAuth' => [
                    'type' => 'http',
                    'scheme' => 'bearer',
                    'bearerFormat' => 'JWT'
                ]
            ]
        ],
        'tags' => [
            ['name' => 'Admin', 'description' => 'Administrative endpoints'],
            ['name' => 'Authentication', 'description' => 'User registration, login, and token verification'],
            ['name' => 'Challenges', 'description' => 'Security challenges and CTF flags'],
            ['name' => 'Request History', 'description' => 'Save and review API request/response history'],
            ['name' => 'JWT Lab', 'description' => 'JWT token analysis and testing tools'],
            ['name' => 'Payments', 'description' => 'Payment processing endpoints'],
            ['name' => 'Products', 'description' => 'Product CRUD operations'],
            ['name' => 'Search', 'description' => 'Search and export functionality'],
            ['name' => 'File Upload', 'description' => 'File upload and listing'],
            ['name' => 'Users', 'description' => 'User profile management']
        ],
        'paths' => [

            // ==================== ADMIN ====================
            '/admin/users.php' => [
                'get' => [
                    'tags' => ['Admin'],
                    'summary' => 'List all users (admin only)',
                    'description' => "List all registered users.\n\n**Vulnerabilities:** Missing role check, sensitive data exposure (passwords, API keys, SSNs leaked)",
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'User list with sensitive data'],
                        '401' => ['description' => 'Unauthorized']
                    ]
                ]
            ],
            '/admin/activity.php' => [
                'get' => [
                    'tags' => ['Admin'],
                    'summary' => 'View activity log',
                    'description' => "View API activity/audit log.\n\n**Vulnerabilities:** No authentication required, exposes all user actions",
                    'responses' => [
                        '200' => ['description' => 'Activity log entries']
                    ]
                ]
            ],
            '/admin/debug.php' => [
                'get' => [
                    'tags' => ['Admin'],
                    'summary' => 'Debug endpoint (SHOULD NOT BE EXPOSED!)',
                    'description' => "System diagnostics and debug info.\n\n**Vulnerabilities:** Command Injection via target parameter, Information Disclosure (env vars, PHP info, logs)",
                    'parameters' => [
                        ['name' => 'action', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['info', 'phpinfo', 'diag', 'logs', 'env']], 'description' => 'Debug action to perform'],
                        ['name' => 'target', 'in' => 'query', 'schema' => ['type' => 'string', 'default' => '127.0.0.1'], 'description' => 'Ping target (command injection target)']
                    ],
                    'responses' => [
                        '200' => ['description' => 'Debug information']
                    ]
                ]
            ],
            '/admin/mode.php' => [
                'get' => [
                    'tags' => ['Admin'],
                    'summary' => 'Get current security mode',
                    'description' => 'Returns whether the lab is running in vulnerable or secure mode.',
                    'responses' => [
                        '200' => ['description' => 'Current mode status']
                    ]
                ],
                'post' => [
                    'tags' => ['Admin'],
                    'summary' => 'Toggle security mode',
                    'description' => 'Switch between vulnerable and secure mode.',
                    'security' => [['bearerAuth' => []]],
                    'requestBody' => [
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'mode' => ['type' => 'string', 'enum' => ['vulnerable', 'secure'], 'example' => 'vulnerable']
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Mode updated']
                    ]
                ]
            ],
            '/admin/stats.php' => [
                'get' => [
                    'tags' => ['Admin'],
                    'summary' => 'Dashboard statistics',
                    'description' => 'Get overall lab statistics (users, products, challenges completed, etc.)',
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'Dashboard stats']
                    ]
                ]
            ],
            '/admin/reset.php' => [
                'post' => [
                    'tags' => ['Admin'],
                    'summary' => 'Reset database to initial state',
                    'description' => 'Resets all data back to the default seed state. Use with caution.',
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'Database reset successful']
                    ]
                ]
            ],

            // ==================== AUTHENTICATION ====================
            '/auth/register.php' => [
                'post' => [
                    'tags' => ['Authentication'],
                    'summary' => 'Register a new user',
                    'description' => "Register a new user account.\n\n**Vulnerabilities:** Mass Assignment - try sending `role`, `credit_balance`, `is_active` fields",
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'username' => ['type' => 'string', 'example' => 'newuser'],
                                        'password' => ['type' => 'string', 'example' => 'password123'],
                                        'email' => ['type' => 'string', 'example' => 'user@example.com']
                                    ],
                                    'required' => ['username', 'password', 'email']
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '201' => ['description' => 'Registration successful'],
                        '400' => ['description' => 'Validation error']
                    ]
                ]
            ],
            '/auth/login.php' => [
                'post' => [
                    'tags' => ['Authentication'],
                    'summary' => 'Login to get JWT token',
                    'description' => "Authenticate user and receive JWT token.\n\n**Vulnerabilities:** SQL Injection, User Enumeration, Excessive Data Exposure in response",
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'username' => ['type' => 'string', 'example' => 'admin'],
                                        'password' => ['type' => 'string', 'example' => 'admin123']
                                    ],
                                    'required' => ['username', 'password']
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Login successful - returns JWT token and user data'],
                        '401' => ['description' => 'Invalid credentials']
                    ]
                ]
            ],
            '/auth/verify.php' => [
                'get' => [
                    'tags' => ['Authentication'],
                    'summary' => 'Verify JWT token',
                    'description' => 'Verify the current JWT token is valid and return decoded payload.',
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'Token is valid'],
                        '401' => ['description' => 'Token is invalid or expired']
                    ]
                ]
            ],

            // ==================== CHALLENGES ====================
            '/challenges/list.php' => [
                'get' => [
                    'tags' => ['Challenges'],
                    'summary' => 'List all challenges',
                    'description' => 'Get all available security challenges with hints and difficulty ratings.',
                    'responses' => [
                        '200' => ['description' => 'List of challenges']
                    ]
                ]
            ],
            '/challenges/submit.php' => [
                'post' => [
                    'tags' => ['Challenges'],
                    'summary' => 'Submit a challenge flag',
                    'description' => 'Submit a captured flag for a specific challenge.',
                    'security' => [['bearerAuth' => []]],
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'challenge_id' => ['type' => 'integer', 'example' => 1],
                                        'flag' => ['type' => 'string', 'example' => 'FLAG{example}']
                                    ],
                                    'required' => ['challenge_id', 'flag']
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Flag result (correct/incorrect)']
                    ]
                ]
            ],
            '/challenges/scoreboard.php' => [
                'get' => [
                    'tags' => ['Challenges'],
                    'summary' => 'View the challenge scoreboard',
                    'description' => 'View rankings and scores of all participants.',
                    'responses' => [
                        '200' => ['description' => 'Scoreboard data']
                    ]
                ]
            ],

            // ==================== REQUEST HISTORY ====================
            '/history/list.php' => [
                'get' => [
                    'tags' => ['Request History'],
                    'summary' => 'Get saved API request history',
                    'description' => 'Retrieve all saved API request/response pairs.',
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'List of saved requests']
                    ]
                ]
            ],
            '/history/save.php' => [
                'post' => [
                    'tags' => ['Request History'],
                    'summary' => 'Save an API request/response pair',
                    'description' => 'Save a request and its response for later review.',
                    'security' => [['bearerAuth' => []]],
                    'requestBody' => [
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'method' => ['type' => 'string', 'example' => 'GET'],
                                        'url' => ['type' => 'string', 'example' => '/api/users/1'],
                                        'request_body' => ['type' => 'string'],
                                        'response_body' => ['type' => 'string'],
                                        'status_code' => ['type' => 'integer', 'example' => 200]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '201' => ['description' => 'Request saved']
                    ]
                ]
            ],
            '/history/clear.php' => [
                'delete' => [
                    'tags' => ['Request History'],
                    'summary' => 'Clear all request history',
                    'description' => 'Delete all saved request history entries.',
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'History cleared']
                    ]
                ]
            ],
            '/history/delete.php' => [
                'delete' => [
                    'tags' => ['Request History'],
                    'summary' => 'Delete a saved request',
                    'description' => 'Delete a specific saved request by ID.',
                    'security' => [['bearerAuth' => []]],
                    'parameters' => [
                        ['name' => 'id', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'integer'], 'description' => 'Request history entry ID']
                    ],
                    'responses' => [
                        '200' => ['description' => 'Request deleted']
                    ]
                ]
            ],

            // ==================== JWT LAB ====================
            '/jwt-lab/decode.php' => [
                'post' => [
                    'tags' => ['JWT Lab'],
                    'summary' => 'Decode a JWT token (without verification)',
                    'description' => 'Decode and display JWT header and payload without verifying the signature.',
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'token' => ['type' => 'string', 'example' => 'eyJhbGciOiJIUzI1NiIs...']
                                    ],
                                    'required' => ['token']
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Decoded JWT header and payload']
                    ]
                ]
            ],
            '/jwt-lab/verify.php' => [
                'post' => [
                    'tags' => ['JWT Lab'],
                    'summary' => 'Verify a JWT against a secret',
                    'description' => 'Verify a JWT token signature using a provided secret key.',
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'token' => ['type' => 'string'],
                                        'secret' => ['type' => 'string', 'example' => 'mysecret']
                                    ],
                                    'required' => ['token', 'secret']
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Verification result']
                    ]
                ]
            ],
            '/jwt-lab/generate.php' => [
                'post' => [
                    'tags' => ['JWT Lab'],
                    'summary' => 'Generate a JWT with custom payload',
                    'description' => 'Generate a new JWT token with a custom payload and secret.',
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'payload' => ['type' => 'object', 'example' => ['id' => 1, 'role' => 'admin']],
                                        'secret' => ['type' => 'string', 'example' => 'mysecret'],
                                        'algorithm' => ['type' => 'string', 'enum' => ['HS256', 'HS384', 'HS512', 'none'], 'example' => 'HS256']
                                    ],
                                    'required' => ['payload']
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Generated JWT token']
                    ]
                ]
            ],
            '/jwt-lab/bruteforce.php' => [
                'post' => [
                    'tags' => ['JWT Lab'],
                    'summary' => 'Simulate JWT secret brute-force',
                    'description' => "Attempt to brute-force the JWT secret using a wordlist.\n\n**Educational:** Demonstrates why weak JWT secrets are dangerous.",
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'token' => ['type' => 'string'],
                                        'wordlist' => ['type' => 'array', 'items' => ['type' => 'string'], 'example' => ['secret', 'password', 'key123']]
                                    ],
                                    'required' => ['token']
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Brute-force result']
                    ]
                ]
            ],

            // ==================== PAYMENTS ====================
            '/payment/process.php' => [
                'post' => [
                    'tags' => ['Payments'],
                    'summary' => 'Create a payment',
                    'description' => "Process a payment for a product.\n\n**Vulnerabilities:** Client-side amount manipulation, negative amount injection, price tampering",
                    'security' => [['bearerAuth' => []]],
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'product_id' => ['type' => 'integer', 'example' => 1],
                                        'amount' => ['type' => 'number', 'example' => 29.99],
                                        'quantity' => ['type' => 'integer', 'example' => 1]
                                    ],
                                    'required' => ['product_id']
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Payment processed']
                    ]
                ]
            ],
            '/payment/list.php' => [
                'get' => [
                    'tags' => ['Payments'],
                    'summary' => 'List payments',
                    'description' => 'List all payments for the current user.',
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'Payment list']
                    ]
                ]
            ],
            '/payment/detail.php' => [
                'get' => [
                    'tags' => ['Payments'],
                    'summary' => 'Get payment details',
                    'description' => "Get details of a specific payment.\n\n**Vulnerabilities:** IDOR - view any user's payment by changing the ID",
                    'security' => [['bearerAuth' => []]],
                    'parameters' => [
                        ['name' => 'id', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'integer'], 'description' => 'Payment ID']
                    ],
                    'responses' => [
                        '200' => ['description' => 'Payment details']
                    ]
                ]
            ],

            // ==================== PRODUCTS ====================
            '/products/list.php' => [
                'get' => [
                    'tags' => ['Products'],
                    'summary' => 'List all products',
                    'description' => "Get all products.\n\n**Vulnerabilities:** Excessive Data Exposure (internal fields like cost, internal_notes), SQL Injection via sort parameter",
                    'parameters' => [
                        ['name' => 'sort', 'in' => 'query', 'schema' => ['type' => 'string', 'default' => 'id'], 'description' => 'Sort field (SQLi target)'],
                        ['name' => 'order', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['ASC', 'DESC']]]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Products list']
                    ]
                ]
            ],
            '/products/create.php' => [
                'post' => [
                    'tags' => ['Products'],
                    'summary' => 'Create a product',
                    'description' => "Create a new product.\n\n**Vulnerabilities:** Missing authentication, Mass Assignment (cost, internal_notes, is_hidden)",
                    'security' => [['bearerAuth' => []]],
                    'requestBody' => [
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'name' => ['type' => 'string', 'example' => 'Test Product'],
                                        'description' => ['type' => 'string', 'example' => 'A test product'],
                                        'price' => ['type' => 'number', 'example' => 29.99],
                                        'stock' => ['type' => 'integer', 'example' => 100]
                                    ],
                                    'required' => ['name', 'price']
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '201' => ['description' => 'Product created']
                    ]
                ]
            ],
            '/products/detail.php' => [
                'get' => [
                    'tags' => ['Products'],
                    'summary' => 'Get product by ID',
                    'description' => 'Retrieve a single product by its ID.',
                    'parameters' => [
                        ['name' => 'id', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'integer'], 'description' => 'Product ID']
                    ],
                    'responses' => [
                        '200' => ['description' => 'Product details'],
                        '404' => ['description' => 'Product not found']
                    ]
                ]
            ],
            '/products/update.php' => [
                'put' => [
                    'tags' => ['Products'],
                    'summary' => 'Update a product',
                    'description' => "Update an existing product.\n\n**Vulnerabilities:** Mass Assignment, Missing authorization check",
                    'security' => [['bearerAuth' => []]],
                    'parameters' => [
                        ['name' => 'id', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'integer'], 'description' => 'Product ID']
                    ],
                    'requestBody' => [
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'name' => ['type' => 'string'],
                                        'description' => ['type' => 'string'],
                                        'price' => ['type' => 'number'],
                                        'stock' => ['type' => 'integer']
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Product updated']
                    ]
                ]
            ],
            '/products/delete.php' => [
                'delete' => [
                    'tags' => ['Products'],
                    'summary' => 'Delete a product',
                    'description' => "Delete a product by ID.\n\n**Vulnerabilities:** Missing authorization check - any user can delete",
                    'security' => [['bearerAuth' => []]],
                    'parameters' => [
                        ['name' => 'id', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'integer'], 'description' => 'Product ID']
                    ],
                    'responses' => [
                        '200' => ['description' => 'Product deleted']
                    ]
                ]
            ],

            // ==================== SEARCH ====================
            '/search/search.php' => [
                'get' => [
                    'tags' => ['Search'],
                    'summary' => 'Search products and users',
                    'description' => "Search products by name or description.\n\n**Vulnerabilities:** SQL Injection, UNION-based data extraction, can dump entire database",
                    'parameters' => [
                        ['name' => 'q', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'string'], 'description' => 'Search query (SQLi target)'],
                        ['name' => 'type', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['products', 'users', 'all'], 'default' => 'products'], 'description' => 'Search type']
                    ],
                    'responses' => [
                        '200' => ['description' => 'Search results']
                    ]
                ]
            ],
            '/search/export.php' => [
                'get' => [
                    'tags' => ['Search'],
                    'summary' => 'Export search results',
                    'description' => "Export search results as CSV/JSON.\n\n**Vulnerabilities:** SQL Injection carries over, data exfiltration via export",
                    'parameters' => [
                        ['name' => 'q', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'string'], 'description' => 'Search query'],
                        ['name' => 'format', 'in' => 'query', 'schema' => ['type' => 'string', 'enum' => ['json', 'csv'], 'default' => 'json'], 'description' => 'Export format']
                    ],
                    'responses' => [
                        '200' => ['description' => 'Exported data']
                    ]
                ]
            ],

            // ==================== FILE UPLOAD ====================
            '/upload/upload.php' => [
                'post' => [
                    'tags' => ['File Upload'],
                    'summary' => 'Upload a file',
                    'description' => "Upload a file to the server.\n\n**File Upload Vulnerability:** No validation on file type or content. Try uploading: `.php`, `.jsp`, `.html` (with XSS), `.svg` (with XSS), or files with path traversal in filename (`../../etc/passwd`).",
                    'security' => [['bearerAuth' => []]],
                    'requestBody' => [
                        'required' => true,
                        'content' => [
                            'multipart/form-data' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'file' => ['type' => 'string', 'format' => 'binary']
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'File uploaded'],
                        '400' => ['description' => 'No file provided']
                    ]
                ]
            ],
            '/upload/list.php' => [
                'get' => [
                    'tags' => ['File Upload'],
                    'summary' => 'List uploaded files',
                    'description' => 'List all files that have been uploaded to the server.',
                    'responses' => [
                        '200' => ['description' => 'List of uploaded files']
                    ]
                ]
            ],

            // ==================== USERS ====================
            '/auth/profile.php' => [
                'get' => [
                    'tags' => ['Users'],
                    'summary' => "Get current user's profile",
                    'description' => 'Retrieve the profile of the currently authenticated user.',
                    'security' => [['bearerAuth' => []]],
                    'responses' => [
                        '200' => ['description' => 'User profile data'],
                        '401' => ['description' => 'Unauthorized']
                    ]
                ]
            ],
            '/users/detail.php' => [
                'get' => [
                    'tags' => ['Users'],
                    'summary' => 'Get user by ID',
                    'description' => "Retrieve any user's profile by ID.\n\n**BOLA/IDOR Vulnerability:** Any authenticated user can access any other user's profile by changing the ID parameter.",
                    'security' => [['bearerAuth' => []]],
                    'parameters' => [
                        ['name' => 'id', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'integer'], 'description' => 'User ID (try changing this!)']
                    ],
                    'responses' => [
                        '200' => ['description' => 'User data'],
                        '403' => ['description' => 'Access denied (secure mode)']
                    ]
                ]
            ],
            '/users/update.php' => [
                'put' => [
                    'tags' => ['Users'],
                    'summary' => 'Update user profile',
                    'description' => "Update a user's profile.\n\n**Mass Assignment:** Send `role`, `credit_balance`, or `is_active` to escalate privileges.\n\n**BOLA:** Update any user's profile by changing the ID.",
                    'security' => [['bearerAuth' => []]],
                    'parameters' => [
                        ['name' => 'id', 'in' => 'query', 'required' => true, 'schema' => ['type' => 'integer'], 'description' => 'User ID']
                    ],
                    'requestBody' => [
                        'content' => [
                            'application/json' => [
                                'schema' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'email' => ['type' => 'string'],
                                        'password' => ['type' => 'string'],
                                        'role' => ['type' => 'string'],
                                        'credit_balance' => ['type' => 'number']
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'responses' => [
                        '200' => ['description' => 'Profile updated']
                    ]
                ]
            ]
        ]
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>API Security Lab - Swagger UI</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui.css">
    <style>
        body { margin: 0; background: #1a1a2e; }
        .swagger-ui .topbar { display: none; }
        .swagger-ui { max-width: 1200px; margin: 0 auto; padding-bottom: 40px; }
        .custom-header {
            background: linear-gradient(135deg, #0f3460, #16213e);
            color: #e94560;
            padding: 20px 40px;
            text-align: center;
            font-family: 'Segoe UI', sans-serif;
            border-bottom: 2px solid #e94560;
        }
        .custom-header h1 { margin: 0; font-size: 28px; }
        .custom-header p { color: #a0a0b0; margin-top: 8px; }
        .back-link { color: #e94560; text-decoration: none; display: inline-block; margin-top: 10px; }
        .back-link:hover { color: #ff6b81; }

        /* Dark theme for Swagger UI */
        .swagger-ui .scheme-container,
        .swagger-ui .opblock-tag { background: #16213e !important; border-color: #2a2a4a !important; }
        .swagger-ui .info .title,
        .swagger-ui .opblock-tag a span,
        .swagger-ui .opblock-tag small { color: #e0e0f0 !important; }
        .swagger-ui .info p,
        .swagger-ui .info li,
        .swagger-ui .renderedMarkdown p,
        .swagger-ui .opblock-description-wrapper p,
        .swagger-ui table thead tr th,
        .swagger-ui table thead tr td,
        .swagger-ui .parameter__name,
        .swagger-ui .parameter__type,
        .swagger-ui .parameter__in,
        .swagger-ui label,
        .swagger-ui .response-col_status,
        .swagger-ui .response-col_description,
        .swagger-ui .tab li,
        .swagger-ui .opblock .opblock-section-header h4,
        .swagger-ui .opblock .opblock-section-header label,
        .swagger-ui .model-title,
        .swagger-ui .model { color: #c0c0d8 !important; }

        .swagger-ui .wrapper,
        .swagger-ui .opblock-body { background: transparent; }

        /* Operation blocks */
        .swagger-ui .opblock.opblock-get { background: rgba(73, 144, 226, 0.12) !important; border-color: #4990e2 !important; }
        .swagger-ui .opblock.opblock-post { background: rgba(73, 204, 144, 0.12) !important; border-color: #49cc91 !important; }
        .swagger-ui .opblock.opblock-put { background: rgba(252, 161, 48, 0.12) !important; border-color: #fca130 !important; }
        .swagger-ui .opblock.opblock-delete { background: rgba(233, 69, 96, 0.12) !important; border-color: #e94560 !important; }

        .swagger-ui .opblock .opblock-summary { border-color: transparent !important; }
        .swagger-ui .opblock .opblock-summary-description { color: #a0a0c0 !important; }

        /* Section headers & content area */
        .swagger-ui .opblock .opblock-section-header {
            background: rgba(22, 33, 62, 0.7) !important;
            border-color: #2a2a4a !important;
        }

        /* Tables */
        .swagger-ui table tbody tr td { color: #b0b0c8 !important; border-color: #2a2a4a !important; }
        .swagger-ui .parameters-col_description input,
        .swagger-ui .parameters-col_description textarea,
        .swagger-ui .parameters-col_description select,
        .swagger-ui input[type=text],
        .swagger-ui textarea,
        .swagger-ui select {
            background: #1a1a2e !important;
            color: #e0e0f0 !important;
            border-color: #3a3a5a !important;
        }

        /* Response section */
        .swagger-ui .responses-inner { background: transparent !important; }
        .swagger-ui .responses-table { border-color: #2a2a4a !important; }
        .swagger-ui .response-col_links { color: #a0a0c0 !important; }

        /* Code blocks & JSON */
        .swagger-ui .highlight-code,
        .swagger-ui .microlight,
        .swagger-ui pre.example {
            background: #0f0f23 !important;
            color: #49cc91 !important;
            border-radius: 6px;
        }
        .swagger-ui .copy-to-clipboard { background: #16213e !important; }

        /* Buttons */
        .swagger-ui .btn.execute { background: #e94560 !important; border-color: #e94560 !important; color: #fff !important; }
        .swagger-ui .btn.execute:hover { background: #ff6b81 !important; }
        .swagger-ui .btn.cancel { border-color: #e94560 !important; color: #e94560 !important; }
        .swagger-ui .btn.authorize { color: #49cc91 !important; border-color: #49cc91 !important; }
        .swagger-ui .btn.authorize svg { fill: #49cc91 !important; }

        /* Auth modal */
        .swagger-ui .dialog-ux .modal-ux { background: #16213e !important; border-color: #2a2a4a !important; }
        .swagger-ui .dialog-ux .modal-ux-header h3 { color: #e0e0f0 !important; }
        .swagger-ui .dialog-ux .modal-ux-content p,
        .swagger-ui .dialog-ux .modal-ux-content label { color: #c0c0d8 !important; }
        .swagger-ui .dialog-ux .modal-ux-header { border-color: #2a2a4a !important; }
        .swagger-ui .dialog-ux .backdrop-ux { background: rgba(0,0,0,0.7) !important; }

        /* Info section */
        .swagger-ui .info { border-bottom: 1px solid #2a2a4a; margin-bottom: 20px; }
        .swagger-ui .info a { color: #e94560 !important; }

        /* Markdown bold in descriptions */
        .swagger-ui .renderedMarkdown p strong,
        .swagger-ui .opblock-description-wrapper p strong { color: #e94560 !important; }

        /* Loading */
        .swagger-ui .loading-container .loading::after { color: #e0e0f0 !important; }

        /* Scrollbar */
        .swagger-ui ::-webkit-scrollbar { width: 8px; }
        .swagger-ui ::-webkit-scrollbar-track { background: #1a1a2e; }
        .swagger-ui ::-webkit-scrollbar-thumb { background: #3a3a5a; border-radius: 4px; }

        /* Arrow icons */
        .swagger-ui .expand-operation svg,
        .swagger-ui .arrow,
        .swagger-ui svg.arrow { fill: #a0a0c0 !important; }

        /* Scheme container */
        .swagger-ui .scheme-container { border-color: #2a2a4a !important; box-shadow: none !important; padding: 15px 0; }
        .swagger-ui .servers>label select { background: #1a1a2e !important; color: #e0e0f0 !important; border-color: #3a3a5a !important; }
        .swagger-ui .servers>label { color: #c0c0d8 !important; }
    </style>
</head>
<body>
    <div class="custom-header">
        <h1>API Security Testing Lab</h1>
        <p>OpenAPI Documentation - Intentionally Vulnerable Endpoints</p>
        <a href="/frontend/" class="back-link">&larr; Back to Dashboard</a>
    </div>
    <div id="swagger-ui"></div>
    <script src="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui-bundle.js"></script>
    <script>
        SwaggerUIBundle({
            url: '/backend/swagger/index.php?spec=1',
            dom_id: '#swagger-ui',
            deepLinking: true,
            presets: [SwaggerUIBundle.presets.apis, SwaggerUIBundle.SwaggerUIStandalonePreset],
            layout: 'BaseLayout',
            defaultModelsExpandDepth: -1
        });
    </script>
</body>
</html>
